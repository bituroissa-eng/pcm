<div class="product-form-card">
    <div class="product-form-header">
        <div>
            <h3 class="product-form-title">{{ $product ? 'Edit Product' : 'Add New Product' }}</h3>
            <p class="product-form-note">Register a product, assign a category, and set pricing details clearly for your team.</p>
        </div>
        <button type="button" class="close-modal" aria-label="Close form">✕</button>
    </div>

    <form action="{{ $product ? route('manager.product.update', $product->id) : route('manager.product.store') }}" method="POST">
        @csrf
        @if($product)
            @method('PUT')
        @endif

        <div class="form-group">
            <label class="form-label">Product Name</label>
            <input type="text" name="name" class="form-control" value="{{ $product ? $product->name : '' }}" placeholder="Product name" required>
        </div>

        <div class="grid-2">
            <div class="form-group">
                <label class="form-label">SKU / Barcode</label>
                <input type="text" name="sku" class="form-control" value="{{ $product ? $product->sku : '' }}" placeholder="Scan barcode or enter SKU" required>
                <small style="font-size:12px;color:var(--text-secondary);">Use a barcode scanner or enter SKU manually.</small>
            </div>
            <div class="form-group">
                <label class="form-label">Category</label>
                <div class="category-select-row">
                    <select name="product_category_id" class="form-control" required>
                        <option value="">Select Category</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ ($product && $product->product_category_id == $category->id) ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    <button type="button" class="btn btn-sm btn-secondary" id="openCategoryBtn" title="Add new category">+ Add</button>
                </div>
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">Selling Price (Tsh)</label>
            <input type="number" step="1" min="0" inputmode="numeric" name="selling_price" class="form-control" value="{{ $product ? intval($product->selling_price) : '0' }}" required>
        </div>

        <div class="grid-2">
            <div class="form-group">
                <label class="form-label">Discount Type</label>
                <select name="discount_type" class="form-control" required id="discount_type">
                    <option value="none" {{ ($product && $product->discount_type == 'none') ? 'selected' : '' }}>None</option>
                    <option value="fixed" {{ ($product && $product->discount_type == 'fixed') ? 'selected' : '' }}>Fixed Amount</option>
                    <option value="percentage" {{ ($product && $product->discount_type == 'percentage') ? 'selected' : '' }}>Percentage</option>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Discount Value</label>
                <input type="number" step="1" min="0" inputmode="numeric" name="discount_value" class="form-control" value="{{ $product ? intval($product->discount_value) : '0' }}" required>
            </div>
        </div>

        <div class="grid-2">
            <div class="form-group">
                <label class="form-label">Expiry Date</label>
                <input type="date" name="expiry_date" class="form-control" value="{{ ($product && $product->expiry_date) ? $product->expiry_date->format('Y-m-d') : '' }}">
            </div>
            <div class="form-group">
                <label class="form-label">Product Status</label>
                <select name="status" class="form-control" required>
                <option value="active" {{ ($product && $product->status == 'active') ? 'selected' : '' }}>Active</option>
                <option value="inactive" {{ ($product && $product->status == 'inactive') ? 'selected' : '' }}>Inactive</option>
            </select>
        </div>

        <div class="form-group">
            <label class="form-label">Description (Optional)</label>
            <textarea name="description" class="form-control textarea-lg" rows="3" placeholder="Add product description, notes, or special details.">{{ $product ? $product->description : '' }}</textarea>
        </div>

        <div class="modal-actions" style="justify-content:flex-end;">
            <button type="button" class="btn btn-secondary close-modal">Cancel</button>
            <button type="submit" class="btn btn-primary">{{ $product ? 'Update Product' : 'Register Product' }}</button>
        </div>
    </form>
</div>

<div id="categoryModal" class="modal-overlay">
    <div class="modal-card">
        <div class="product-form-header" style="margin-bottom:18px;">
            <div>
                <h3 class="product-form-title" style="font-size:18px;">Add Product Category</h3>
                <p class="product-form-note" style="margin-top:4px;">Create a category and then assign it to your product.</p>
            </div>
            <button type="button" class="close-modal" id="closeCategoryModal" aria-label="Close category modal">✕</button>
        </div>

        <div class="form-group">
            <label class="form-label" for="newCategoryName">Category Name</label>
            <input type="text" id="newCategoryName" class="form-control" placeholder="Category name" required>
        </div>
        <div class="form-group">
            <label class="form-label" for="newCategoryDescription">Description (Optional)</label>
            <textarea id="newCategoryDescription" class="form-control textarea-lg" rows="3" placeholder="Description (optional)"></textarea>
        </div>
        <div class="modal-actions" style="justify-content:flex-end;">
            <button type="button" class="btn btn-primary" id="saveCategoryBtn">Add Category</button>
        </div>
    </div>
</div>

