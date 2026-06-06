<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ProductCategory;
use App\Models\Product;
use App\Models\UserCategory;
use App\Models\User;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\Sale;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class ManagerController extends Controller
{
    // Product Category Management
    public function productCategoryIndex()
    {
        if (auth()->user() && !auth()->user()->hasPagePermission('products.index', 'view')) {
            abort(403, 'You do not have permission to view product categories.');
        }
        $categories = ProductCategory::withCount('products')->orderBy('name')->get();
        return view('product_categories.index', compact('categories'));
    }

    public function storeProductCategory(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $category = ProductCategory::create($request->all());

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json($category, 201);
        }

        return back()->with('success', 'Product category created successfully!');
    }

    public function destroyProductCategory($id)
    {
        ProductCategory::destroy($id);
        return back()->with('success', 'Product category deleted successfully!');
    }

    // Create a user category for manager/staff role assignments
    public function storeUserCategory(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'role' => 'required|string|in:cashier,sales-man,manager',
            'page_permissions' => 'nullable|array',
            'page_permissions.*' => 'nullable|string|in:view,edit,delete',
        ]);

        UserCategory::create([
            'name' => $request->name,
            'role' => $request->role,
            'page_permissions' => $request->input('page_permissions', []),
        ]);

        return back()->with('success', 'User category registered successfully!');
    }

    // Update page-level permissions for a user category
    public function updateCategoryPermissions(Request $request, $id)
    {
        $allowedPages = [
            'dashboard',
            'pos.index',
            'pos.reports',
            'products.index',
            'purchases.index',
            'profile.edit',
            'helpdesk.create',
        ];

        $request->validate([
            'permissions' => 'required|array',
            'permissions.*' => 'required|string|in:view,edit,delete',
        ]);

        $permissions = array_filter($request->input('permissions', []), function ($value, $key) use ($allowedPages) {
            return in_array($key, $allowedPages, true);
        }, ARRAY_FILTER_USE_BOTH);

        $category = UserCategory::findOrFail($id);
        $category->page_permissions = $permissions;
        $category->save();

        return back()->with('success', 'Page permissions updated successfully for ' . $category->name);
    }

    // Product Creation (Manual)
    public function storeProduct(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'sku' => 'required|string|max:255|unique:products,sku',
            'product_category_id' => 'required|exists:product_categories,id',
            'purchase_price' => 'required|numeric|min:0',
            'selling_price' => 'required|numeric|min:0',
            'discount_type' => 'required|string|in:none,fixed,percentage',
            'discount_value' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'quantity' => 'nullable|integer|min:0',
        ]);

        $data = $request->all();
        $data['quantity'] = $request->input('quantity', 0);

        Product::create($data);

        return back()->with('success', 'Product registered successfully!');
    }

    // Product Update
    public function updateProduct(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $request->validate([
            'name' => 'required|string|max:255',
            'sku' => 'required|string|max:255|unique:products,sku,' . $product->id,
            'product_category_id' => 'required|exists:product_categories,id',
            'purchase_price' => 'required|numeric|min:0',
            'selling_price' => 'required|numeric|min:0',
            'discount_type' => 'required|string|in:none,fixed,percentage',
            'discount_value' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'quantity' => 'required|integer|min:0',
        ]);

        $product->update($request->all());

        return back()->with('success', 'Product updated successfully!');
    }

    // Delete Product
    public function destroyProduct($id)
    {
        Product::destroy($id);
        return back()->with('success', 'Product deleted successfully!');
    }

    // Download Sample Product Import CSV template
    public function downloadTemplate()
    {
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="pcm_product_import_template.csv"',
        ];

        $callback = function () {
            $file = fopen('php://output', 'w');
            // header row
            fputcsv($file, [
                'Product Name', 
                'SKU (Barcode/QR)', 
                'Category Name', 
                'Purchase Price', 
                'Selling Price', 
                'Discount Type (none/fixed/percentage)', 
                'Discount Value', 
                'Product Description', 
                'Initial Stock Quantity'
            ]);
            // sample row
            fputcsv($file, ['Coca Cola 500ml', '5449000000996', 'Beverages', '0.80', '1.20', 'percentage', '10', 'Refreshing cola beverage', '100']);
            fputcsv($file, ['Soap Bar Extra', '8881234567890', 'Toiletries', '1.50', '2.50', 'fixed', '0.50', 'Antiseptic soap bar', '50']);
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    // Bulky CSV Import
    public function importProducts(Request $request)
    {
        $request->validate([
            'csv_file' => 'required|file|mimes:csv,txt|max:4096',
        ]);

        $file = $request->file('csv_file');
        $path = $file->getRealPath();

        $rows = array_map('str_getcsv', file($path));
        $header = array_shift($rows);

        $imported = 0;
        $skipped = 0;

        DB::beginTransaction();
        try {
            foreach ($rows as $row) {
                if (count($row) < 7 || empty($row[0]) || empty($row[1])) {
                    $skipped++;
                    continue;
                }

                $name = trim($row[0]);
                $sku = trim($row[1]);
                $categoryName = trim($row[2]);
                $purchasePrice = floatval($row[3]);
                $sellingPrice = floatval($row[4]);
                $discountType = strtolower(trim($row[5]));
                $discountValue = floatval($row[6]);
                $description = isset($row[7]) ? trim($row[7]) : '';
                $quantity = isset($row[8]) ? intval($row[8]) : 0;

                // Validate values
                if (!in_array($discountType, ['none', 'fixed', 'percentage'])) {
                    $discountType = 'none';
                }

                // Check SKU duplicate
                if (Product::where('sku', $sku)->exists()) {
                    $skipped++;
                    continue;
                }

                // Find or create category
                $category = ProductCategory::firstOrCreate(
                    ['name' => $categoryName],
                    ['description' => 'Automatically created via bulk CSV import.']
                );

                Product::create([
                    'name' => $name,
                    'sku' => $sku,
                    'product_category_id' => $category->id,
                    'purchase_price' => $purchasePrice,
                    'selling_price' => $sellingPrice,
                    'discount_type' => $discountType,
                    'discount_value' => $discountValue,
                    'description' => $description,
                    'quantity' => $quantity,
                ]);

                $imported++;
            }
            DB::commit();
            return back()->with('success', "Import complete! $imported products imported. $skipped skipped.");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to import CSV: ' . $e->getMessage());
        }
    }

    // Register Team Member (Managers can do this)
    public function storeTeamMember(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users',
            'email' => 'nullable|email|max:255|unique:users',
            'password' => 'required|string|min:6',
            'user_category_id' => 'required|exists:user_categories,id',
        ]);

        $category = UserCategory::findOrFail($request->user_category_id);

        User::create([
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $category->role, // inherits role mapped to that user category
            'user_category_id' => $category->id,
            'status' => 'active',
        ]);

        return back()->with('success', 'Team member registered successfully under ' . $category->name);
    }

    // Select Role mapping for User Categories
    public function updateCategoryRole(Request $request, $id)
    {
        $request->validate([
            'role' => 'required|string|in:manager,cashier,sales-man',
        ]);

        $category = UserCategory::findOrFail($id);
        $category->role = $request->role;
        $category->save();

        // Sync roles of all active users in this category!
        User::where('user_category_id', $category->id)->update(['role' => $request->role]);

        return back()->with('success', 'User category role mapped successfully! Associated users synced.');
    }

    // Purchasing - Product lookup API for Auto-complete / scan
    public function searchProduct(Request $request)
    {
        $q = $request->get('query');
        $products = Product::where('name', 'LIKE', "%{$q}%")
            ->orWhere('sku', '=', $q)
            ->limit(10)
            ->get();

        return response()->json($products);
    }

    // Process Purchases (add stock and create purchase record)
    public function storePurchase(Request $request)
    {
        if (auth()->user() && !auth()->user()->hasPagePermission('purchases.index', 'edit')) {
            return back()->with('error', 'You do not have permission to process purchases.');
        }

        $request->validate([
            'purchase_date' => 'required|date',
            'shipping_fee' => 'required|numeric|min:0',
            'tax' => 'required|numeric|min:0',
            'cart_items' => 'required|json', // array of {id, qty, cost, expiry}
        ]);

        $items = json_decode($request->cart_items, true);
        if (empty($items)) {
            return back()->with('error', 'Purchase cart is empty!');
        }

        DB::beginTransaction();
        try {
            $totalAmount = 0;
            $purchaseItemsData = [];

            foreach ($items as $item) {
                $product = Product::findOrFail($item['id']);
                $subtotal = $item['qty'] * $item['cost'];
                $totalAmount += $subtotal;

                // Prepare purchase item details
                $purchaseItemsData[] = [
                    'product_id' => $product->id,
                    'quantity' => $item['qty'],
                    'purchase_price' => $item['cost'],
                    'expiry_date' => !empty($item['expiry']) ? $item['expiry'] : null,
                ];

                // Update product quantity and purchase price in inventory
                $product->quantity += $item['qty'];
                $product->purchase_price = $item['cost']; // sync latest cost price
                $product->save();
            }

            // Total is items total + shipping + tax
            $grandTotal = $totalAmount + $request->shipping_fee + $request->tax;

            // Create Purchase log
            $purchase = Purchase::create([
                'purchase_date' => $request->purchase_date,
                'shipping_fee' => $request->shipping_fee,
                'tax' => $request->tax,
                'total_amount' => $grandTotal,
                'created_by' => auth()->id(),
            ]);

            foreach ($purchaseItemsData as $itemData) {
                $itemData['purchase_id'] = $purchase->id;
                $itemData['created_at'] = now();
                $itemData['updated_at'] = now();
                PurchaseItem::create($itemData);
            }

            DB::commit();
            return back()->with('success', 'Purchase completed successfully and inventory replenished!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Purchase failed: ' . $e->getMessage());
        }
    }

    public function editPurchase($id)
    {
        if (auth()->user() && !auth()->user()->hasPagePermission('purchases.index', 'edit')) {
            abort(403, 'You do not have permission to edit purchase orders.');
        }

        $purchase = Purchase::with(['items.product'])->findOrFail($id);
        return view('purchases.edit', compact('purchase'));
    }

    public function updatePurchase(Request $request, $id)
    {
        if (auth()->user() && !auth()->user()->hasPagePermission('purchases.index', 'edit')) {
            return back()->with('error', 'You do not have permission to update purchase orders.');
        }

        $purchase = Purchase::with('items')->findOrFail($id);

        $request->validate([
            'purchase_date' => 'required|date',
            'shipping_fee' => 'required|numeric|min:0',
            'tax' => 'required|numeric|min:0',
        ]);

        $itemsTotal = $purchase->items->sum(function ($item) {
            return $item->quantity * $item->purchase_price;
        });

        $purchase->update([
            'purchase_date' => $request->purchase_date,
            'shipping_fee' => $request->shipping_fee,
            'tax' => $request->tax,
            'total_amount' => $itemsTotal + $request->shipping_fee + $request->tax,
        ]);

        return redirect()->route('purchases.index')->with('success', 'Purchase updated successfully.');
    }

    public function destroyPurchase($id)
    {
        if (auth()->user() && !auth()->user()->hasPagePermission('purchases.index', 'delete')) {
            return back()->with('error', 'You do not have permission to delete purchase orders.');
        }

        $purchase = Purchase::with('items')->findOrFail($id);

        DB::transaction(function () use ($purchase) {
            foreach ($purchase->items as $item) {
                $product = Product::find($item->product_id);
                if ($product) {
                    $product->quantity = max(0, $product->quantity - $item->quantity);
                    $product->save();
                }
            }

            $purchase->delete();
        });

        return back()->with('success', 'Purchase deleted successfully and inventory adjusted.');
    }

    // Display purchases management interface
    public function purchaseIndex()
    {
        if (auth()->user() && !auth()->user()->hasPagePermission('purchases.index', 'view')) {
            abort(403, 'You do not have permission to view purchases.');
        }

        $purchases = Purchase::with(['creator', 'items.product'])->latest()->get();
        $products = Product::orderBy('name')->get();

        $soldQuantities = \App\Models\SaleItem::selectRaw('product_id, SUM(quantity) as total_sold')
            ->groupBy('product_id')
            ->pluck('total_sold', 'product_id');

        $purchaseItemSummaries = PurchaseItem::selectRaw('product_id, SUM(quantity) as total_purchased, AVG(purchase_price) as average_cost, MAX(expiry_date) as latest_expiry')
            ->with(['product.category'])
            ->groupBy('product_id')
            ->get();

        return view('purchases.index', compact('purchases', 'products', 'purchaseItemSummaries', 'soldQuantities'));
    }
}
