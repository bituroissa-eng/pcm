<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use Illuminate\Support\Facades\DB;

class POSController extends Controller
{
    // POS main page
    public function index()
    {
        if (auth()->user() && !auth()->user()->hasPagePermission('pos.index', 'view')) {
            abort(403, 'You do not have permission to access the POS terminal.');
        }

        $products = Product::where('quantity', '>', 0)->orderBy('name')->paginate(30);
        return view('pos.index', compact('products'));
    }

    // POS sales list / reports
    public function salesReport(Request $request)
    {
        if (auth()->user() && !auth()->user()->hasPagePermission('pos.reports', 'view')) {
            abort(403, 'You do not have permission to view POS reports.');
        }

        $summaryQuery = Sale::query();
        $this->applySaleFilters($summaryQuery, $request);

        $sales = (clone $summaryQuery)
            ->with('cashier', 'items.product')
            ->orderBy('sale_date', 'desc')
            ->paginate(20)
            ->withQueryString();

        $invoiceCount = (clone $summaryQuery)->count();
        $totalSalesAmount = (clone $summaryQuery)->sum('total_amount');
        $totalTax = (clone $summaryQuery)->sum('tax');
        $totalShipping = (clone $summaryQuery)->sum('shipping_fee');
        $totalDiscount = (clone $summaryQuery)->sum('discount_amount');
        $saleIds = (clone $summaryQuery)->pluck('id')->toArray();
        $totalUnitsSold = SaleItem::whereIn('sale_id', $saleIds)->sum('quantity');
        $averageInvoice = $invoiceCount > 0 ? round($totalSalesAmount / $invoiceCount) : 0;

        $cashiers = \App\Models\User::whereIn('role', ['manager', 'cashier', 'sales-man'])->get();
        $products = Product::orderBy('name')->get();

        return view('pos.reports', compact(
            'sales', 'cashiers', 'products', 'invoiceCount',
            'totalSalesAmount', 'totalTax', 'totalShipping',
            'totalDiscount', 'totalUnitsSold', 'averageInvoice'
        ));
    }

    private function applySaleFilters(&$query, Request $request)
    {
        if ($request->filled('cashier_id')) {
            $query->where('cashier_id', $request->cashier_id);
        }

        if ($request->filled('start_date')) {
            $query->whereDate('sale_date', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('sale_date', '<=', $request->end_date);
        }

        if ($request->filled('product_id')) {
            $query->whereHas('items', function ($q) use ($request) {
                $q->where('product_id', $request->product_id);
            });
        }

        if ($request->filled('invoice_number')) {
            $query->where('invoice_number', 'like', '%' . $request->invoice_number . '%');
        }
    }

    // Checkout process
    public function checkout(Request $request)
    {
        $request->validate([
            'shipping_fee' => 'nullable|numeric|min:0',
            'tax' => 'nullable|numeric|min:0',
            'discount_amount' => 'nullable|numeric|min:0',
            'cart_items' => 'required|json', // array of {id, qty}
        ]);

        $items = json_decode($request->cart_items, true);
        if (empty($items)) {
            return response()->json(['success' => false, 'message' => 'Your cart is empty!'], 400);
        }

        DB::beginTransaction();
        try {
            $subtotal = 0;
            $saleItemsData = [];

            foreach ($items as $item) {
                $product = Product::findOrFail($item['id']);
                
                if ($product->quantity < $item['qty']) {
                    throw new \Exception("Insufficient stock for product: " . $product->name . " (Available: " . $product->quantity . ")");
                }

                $price = $product->final_price;
                $lineSubtotal = $price * $item['qty'];
                $subtotal += $lineSubtotal;

                // Track applied discount per item if any
                $discountApplied = $product->selling_price - $price;

                $saleItemsData[] = [
                    'product_id' => $product->id,
                    'quantity' => $item['qty'],
                    'price' => $product->selling_price,
                    'discount_applied' => $discountApplied,
                    'subtotal' => $lineSubtotal,
                ];

                // Deduct stock
                $product->quantity -= $item['qty'];
                $product->save();
            }

            $shippingFee = $request->input('shipping_fee', 0);
            $tax = $request->input('tax', 0);
            $discountAmount = $request->input('discount_amount', 0);
            $grandTotal = $subtotal + $shippingFee + $tax - $discountAmount;
            $grandTotal = max(0, $grandTotal);

            // Generate invoice number e.g. INV-20260528-0001
            $invoiceCount = Sale::whereDate('created_at', now()->toDateString())->count() + 1;
            $invoiceNumber = 'INV-' . now()->format('Ymd') . '-' . str_pad($invoiceCount, 4, '0', STR_PAD_LEFT);

            $sale = Sale::create([
                'sale_date' => now(),
                'invoice_number' => $invoiceNumber,
                'shipping_fee' => $shippingFee,
                'tax' => $tax,
                'discount_amount' => $discountAmount,
                'total_amount' => $grandTotal,
                'cashier_id' => auth()->id(),
            ]);

            foreach ($saleItemsData as $itemData) {
                $itemData['sale_id'] = $sale->id;
                $itemData['created_at'] = now();
                $itemData['updated_at'] = now();
                SaleItem::create($itemData);
            }

            DB::commit();

            // Return sale id so frontend can load receipt modal
            return response()->json([
                'success' => true,
                'message' => 'Sale disbursed successfully!',
                'sale_id' => $sale->id
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => $e->getMessage()], 400);
        }
    }

    // Print Receipt
    public function receipt(Request $request, $id)
    {
        $sale = Sale::with('cashier', 'items.product')->findOrFail($id);
        $receiptNote = $request->query('note', null);
        $receiptFooter = \App\Models\SystemSetting::getValue('receipt_footer', null);
        return view('pos.receipt', compact('sale', 'receiptNote', 'receiptFooter'));
    }
}
