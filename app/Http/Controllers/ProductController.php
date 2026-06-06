<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ProductController extends Controller
{
    // Display product listing with pagination
    public function index()
    {
        if (auth()->user() && !auth()->user()->hasPagePermission('products.index', 'view')) {
            abort(403, 'You do not have permission to view the product catalog.');
        }

        $products = Product::with('category')->latest()->paginate(15);
        $categories = ProductCategory::orderBy('name')->get();
        return view('products.index', compact('products', 'categories'));
    }

    // Show form for creating a new product
    public function create()
    {
        $categories = ProductCategory::orderBy('name')->get();
        return view('products.form', ['product' => null, 'categories' => $categories]);
    }

    // Store a newly created product
    public function store(Request $request)
    {
        $request->validate([
            'name'                => 'required|string|max:255',
            'sku'                 => 'required|string|max:100|unique:products,sku',
            'product_category_id' => 'required|exists:product_categories,id',
            'selling_price'       => 'required|numeric|min:0',
            'discount_type'       => 'required|in:none,fixed,percentage',
            'discount_value'      => 'required|numeric|min:0',
            'quantity'            => 'nullable|integer|min:0',
            'description'         => 'nullable|string',
            'expiry_date'         => 'nullable|date',
            'status'              => 'nullable|in:active,inactive',
        ]);

        Product::create([
            'name'                => $request->name,
            'sku'                 => $request->sku,
            'product_category_id' => $request->product_category_id,
            'purchase_price'      => 0,
            'selling_price'       => $request->selling_price,
            'discount_type'       => $request->discount_type,
            'discount_value'      => $request->discount_value,
            'quantity'            => $request->quantity ?? 0,
            'description'         => $request->description,
            'expiry_date'         => $request->expiry_date,
            'status'              => $request->status ?? 'active',
        ]);

        return back()->with('success', "Product '{$request->name}' registered successfully!");
    }

    // Show form for editing an existing product
    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $categories = ProductCategory::orderBy('name')->get();
        return view('products.form', ['product' => $product, 'categories' => $categories]);
    }

    // Update an existing product
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $request->validate([
            'name'                => 'required|string|max:255',
            'sku'                 => 'required|string|max:100|unique:products,sku,' . $product->id,
            'product_category_id' => 'required|exists:product_categories,id',
            'selling_price'       => 'required|numeric|min:0',
            'discount_type'       => 'required|in:none,fixed,percentage',
            'discount_value'      => 'required|numeric|min:0',
            'description'         => 'nullable|string',
            'expiry_date'         => 'nullable|date',
            'status'              => 'nullable|in:active,inactive',
        ]);

        $product->update($request->only([
            'name','sku','product_category_id','selling_price',
            'discount_type','discount_value','description','expiry_date','status'
        ]));

        return back()->with('success', 'Product updated successfully!');
    }

    // Delete a product
    public function destroy($id)
    {
        Product::findOrFail($id)->delete();
        return back()->with('success', 'Product deleted successfully!');
    }

    // Download CSV template
    public function downloadTemplate()
    {
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="pcm_product_import_template.csv"',
        ];

        $callback = function () {
            $f = fopen('php://output', 'w');
            fputcsv($f, ['name','sku','description','category','unit','price','discount','discount_type','purchase_price','quantity','expire_date','status']);
            // Example rows
            fputcsv($f, ['Product A','PROD001','Sample description','Electronics','piece','200','20','fixed','150','100','2024-12-31','1']);
            fputcsv($f, ['Product B','PROD002','Sample description','Home Appliances','piece','300','10','percentage','250','50','2025-06-30','1']);
            fputcsv($f, ['Product C','PROD003','Sample description','Furniture','set','500','50','fixed','400','30','2025-12-31','0']);
            fclose($f);
        };

        return response()->stream($callback, 200, $headers);
    }

    // Import products from CSV (alias for importCsv)
    public function importProducts(Request $request)
    {
        return $this->importCsv($request);
    }

    public function checkImportSkus(Request $request)
    {
        $request->validate(['skus' => 'required|array|min:1', 'skus.*' => 'required|string']);
        $skus = array_filter(array_unique(array_map('trim', $request->input('skus', []))));
        $existingSkus = Product::whereIn('sku', $skus)->pluck('sku')->all();
        return response()->json(['duplicates' => array_values($existingSkus)]);
    }

    // Internal CSV import logic
    protected function importCsv(Request $request)
    {
        $request->validate(['csv_file' => 'required|file|mimes:csv,txt|max:5120']);
        $file = $request->file('csv_file');
        $rows = array_map('str_getcsv', file($file->getRealPath()));
        $header = array_shift($rows);
        $header = array_map('strtolower', array_map('trim', $header));

        $imported = 0; $skipped = 0; $updated = 0;
        $updateExisting = $request->boolean('update_existing', false);

        DB::beginTransaction();
        try {
            foreach ($rows as $row) {
                if (count($row) < 4) { $skipped++; continue; }
                $data = array_combine($header, $row);
                $name = trim($data['name'] ?? '');
                $sku  = trim($data['sku'] ?? '');
                if (!$name || !$sku) { $skipped++; continue; }

                $catName = trim($data['category'] ?? 'Uncategorized');
                $cat = ProductCategory::firstOrCreate(['name' => $catName], ['description' => 'Imported']);

                $discountType = strtolower(trim($data['discount_type'] ?? 'none'));
                if (!in_array($discountType, ['none','fixed','percentage'])) $discountType = 'none';

                $product = Product::where('sku', $sku)->first();
                if ($product) {
                    if ($updateExisting) {
                        $product->update([
                            'name'                => $name,
                            'description'         => trim($data['description'] ?? ''),
                            'product_category_id' => $cat->id,
                            'selling_price'       => intval($data['price'] ?? 0),
                            'discount_value'      => intval($data['discount'] ?? 0),
                            'discount_type'       => $discountType,
                            'purchase_price'      => intval($data['purchase_price'] ?? 0),
                            'quantity'            => intval($data['quantity'] ?? $product->quantity),
                            'expiry_date'         => $this->normalizeExpiryDate($data['expire_date'] ?? null),
                            'status'              => (isset($data['status']) && $data['status'] == '1') ? 'active' : 'inactive',
                        ]);
                        $updated++;
                    } else {
                        $skipped++;
                    }
                    continue;
                }

                Product::create([
                    'name'                => $name,
                    'sku'                 => $sku,
                    'description'         => trim($data['description'] ?? ''),
                    'product_category_id' => $cat->id,
                    'selling_price'       => intval($data['price'] ?? 0),
                    'discount_value'      => intval($data['discount'] ?? 0),
                    'discount_type'       => $discountType,
                    'purchase_price'      => intval($data['purchase_price'] ?? 0),
                    'quantity'            => intval($data['quantity'] ?? 0),
                    'expiry_date'         => $this->normalizeExpiryDate($data['expire_date'] ?? null),
                    'status'              => (isset($data['status']) && $data['status'] == '1') ? 'active' : 'inactive',
                ]);
                $imported++;
            }
            DB::commit();
            $message = "Import complete! {$imported} products imported, {$skipped} skipped";
            if ($updated > 0) {
                $message .= ", {$updated} products updated";
            }
            return back()->with('success', $message . '.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Import failed: ' . $e->getMessage());
        }
    }

    protected function normalizeExpiryDate($date)
    {
        $date = trim((string) $date);
        if ($date === '') {
            return null;
        }

        $formats = ['Y-m-d', 'd/m/Y', 'd-m-Y', 'm/d/Y', 'm-d-Y'];
        foreach ($formats as $format) {
            try {
                $parsed = Carbon::createFromFormat($format, $date);
                if ($parsed && $parsed->format($format) === $date) {
                    return $parsed->format('Y-m-d');
                }
            } catch (\Exception $e) {
                // ignore invalid format and continue
            }
        }

        try {
            return Carbon::parse($date)->format('Y-m-d');
        } catch (\Exception $e) {
            return null;
        }
    }

    // AJAX product search
    public function search(Request $request)
    {
        $q = $request->get('q', '');
        $products = Product::with('category')
            ->where(function($query) use ($q) {
                $query->where('name', 'LIKE', "%{$q}%")
                      ->orWhere('sku', 'LIKE', "%{$q}%");
            })
            ->where('quantity', '>', 0)
            ->limit(15)
            ->get()
            ->map(function($p) {
                return [
                    'id' => $p->id,
                    'name' => $p->name,
                    'sku' => $p->sku,
                    'selling_price' => $p->selling_price,
                    'final_price' => $p->final_price,
                    'quantity' => $p->quantity,
                    'category' => $p->category->name ?? '',
                ];
            });

        return response()->json($products);
    }
}
