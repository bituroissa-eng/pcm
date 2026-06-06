@extends('layouts.pcm')

@section('title', 'Product Catalog')
@section('page_title', 'Product Catalog')
@section('page_subtitle', 'Manage and track products in real-time')

@section('content')
<style>
    .product-page-top { display: flex; flex-wrap: wrap; gap: 12px; align-items: center; justify-content: space-between; }
    .product-page-top .btn { min-width: 150px; }
    .product-page-top .btn-secondary { background: rgba(59,130,246,.08); color: var(--text-primary); border-color: transparent; }
    .product-page-top .btn-secondary:hover { background: rgba(59,130,246,.14); }
    .product-form-card { display: flex; flex-direction: column; gap: 18px; padding: 18px 0; }
    .product-form-card .product-form-header { align-items: flex-start; gap: 10px; }
    .product-form-card .product-form-title { margin: 0; font-size: 18px; }
    .product-form-card .product-form-note { color: var(--text-secondary); margin: 0; }
    .product-form-card .form-group { margin-bottom: 0; }
    .product-form-card .form-group small { color: var(--text-secondary); display: block; margin-top: 6px; }
    .product-form-card .category-select-row { display: flex; gap: 10px; align-items: flex-end; }
    .product-form-card .category-select-row select { flex: 1; }
    .product-form-card .form-control { border-radius: 12px; }
    .product-form-card .textarea-lg { min-height: 110px; }
    .product-form-card .modal-actions { gap: 10px; }
    @media (max-width: 720px) { .product-form-card .grid-2 { grid-template-columns: 1fr; } }
    .product-form-card .category-select-row .btn { height: 38px; padding: 0 12px; }
    .product-form-card .form-control { border-radius: 12px; }
    .product-form-card .textarea-lg { min-height: 100px; }
    .product-form-card .modal-actions { gap: 10px; }
    .product-pagination { display: flex; justify-content: center; gap: 8px; flex-wrap: wrap; margin-top: 24px; padding: 12px 14px; background: rgba(255,255,255,.04); border: 1px solid var(--border); border-radius: 16px; }
    .product-pagination .pagination { display: flex; gap: 6px; flex-wrap: wrap; justify-content: center; align-items: center; }
    .product-pagination .pagination li { list-style: none; margin: 0; }
    .product-pagination .pagination a,
    .product-pagination .pagination span { display: inline-flex; align-items: center; justify-content: center; min-width: 40px; min-height: 40px; border-radius: 12px; padding: 0 12px; font-size: 13px; line-height: 1; text-decoration: none; color: var(--text-primary); border: 1px solid var(--border); background: rgba(255,255,255,.02); transition: all .2s ease; }
    .product-pagination .pagination a:hover { border-color: var(--accent); background: rgba(59,130,246,.12); color: var(--text-primary); }
    .product-pagination .pagination .active span { background: var(--accent); color: #fff; border-color: var(--accent); box-shadow: 0 0 0 1px rgba(59,130,246,.2); }
    .product-pagination .pagination .disabled span { opacity: .45; cursor: not-allowed; border-color: transparent; background: transparent; }
    .product-pagination .pagination li:first-child a { border-top-left-radius: 12px; border-bottom-left-radius: 12px; }
    .product-pagination .pagination li:last-child a { border-top-right-radius: 12px; border-bottom-right-radius: 12px; }
    @media (max-width: 640px) { .product-pagination { padding: 10px 8px; } .product-pagination .pagination a, .product-pagination .pagination span { min-width: 34px; min-height: 34px; padding: 0 10px; font-size: 12px; } }

</style>
<style>
    #perPageSelect{
    min-width:80px;
    border-radius:12px;
}

.product-pagination{
    margin-top:24px;
    padding:16px;
    border-radius:16px;
    border:1px solid var(--border);
    background:rgba(255,255,255,.03);
}

.product-pagination nav{
    display:flex;
}

.product-pagination .pagination{
    display:flex;
    gap:6px;
    align-items:center;
    margin:0;
    padding:0;
    list-style:none;
}

.product-pagination .page-item{
    list-style:none;
}

.product-pagination .page-link{
    min-width:40px;
    height:40px;
    display:flex;
    align-items:center;
    justify-content:center;
    border-radius:12px;
    border:1px solid var(--border);
    background:rgba(255,255,255,.03);
    color:var(--text-primary);
    text-decoration:none;
    transition:.2s;
}

.product-pagination .page-link:hover{
    background:rgba(59,130,246,.12);
    border-color:var(--accent);
}

.product-pagination .active .page-link{
    background:var(--accent);
    color:white;
    border-color:var(--accent);
}

.product-pagination .disabled .page-link{
    opacity:.4;
}

@media(max-width:768px){
    .product-pagination > div{
        flex-direction:column;
        text-align:center;
    }
}

.pagination {
    display:flex !important;
    gap:8px;
    align-items:center;
    justify-content:center;
    flex-wrap:wrap;
    list-style:none;
    padding:0;
    margin:0;
}

.page-item{
    list-style:none;
}

.page-link{
    display:flex !important;
    align-items:center;
    justify-content:center;
    min-width:38px;
    height:38px;
    padding:0 14px;
    border-radius:10px;
    border:1px solid var(--border);
    background:rgba(255,255,255,.03);
    color:var(--text-primary);
    text-decoration:none;
}

.page-item.active .page-link{
    background:var(--accent);
    border-color:var(--accent);
    color:white;
}

.page-item.disabled .page-link{
    opacity:.4;
}
</style>

@php
    $canEditProducts = auth()->user()->hasPagePermission('products.index', 'edit');
    $canDeleteProducts = auth()->user()->hasPagePermission('products.index', 'delete');
@endphp

<div class="card mb-6">
    <div class="flex-between mb-4">
        <div>
            <div class="card-title">Bulk Operations</div>
            <div class="card-subtitle">Import multiple products at once or download the import template</div>
        </div>
        <div class="flex-gap">
            <a href="{{ route('manager.product.template') }}" class="btn btn-secondary">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                Download Excel CSV Template
            </a>
        </div>
    </div>
    
    <form id="productImportForm" action="{{ route('manager.product.import') }}" method="POST" enctype="multipart/form-data" class="flex-gap" style="background: rgba(255,255,255,0.02); border: 1px solid var(--border); border-radius: var(--radius); padding: 16px;" {!! $canEditProducts ? '' : 'aria-hidden="true" style="opacity:.5;pointer-events:none;"' !!}>
        @csrf
        <input type="hidden" name="update_existing" id="updateExistingInput" value="0">
        <div style="flex: 1; min-width: 220px;">
            <label class="form-label" style="margin-bottom: 2px;">Upload CSV Product List File</label>
            <input type="file" name="csv_file" id="csvFileInput" class="form-control" accept=".csv" required style="padding: 6px 12px;">
        </div>
        <button type="submit" class="btn btn-primary" style="align-self: flex-end; height: 38px;" {{ $canEditProducts ? '' : 'disabled' }}>
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
            Import Products
        </button>
    </form>
</div>

<div class="card">
    <div class="top-bar flex-between mb-4" style="gap: 16px; flex-wrap: wrap;">
        <div>
            <div class="card-title">Registered Products</div>
            <div class="card-subtitle">Complete list of items in inventory</div>
        </div>
        <div class="product-page-top" style="flex: 1; justify-content: flex-end; min-width: 320px;">
            <input type="text" id="searchBox" class="form-control" placeholder="Search product name or SKU..." style="max-width: 320px;">
            <button class="btn btn-secondary" id="openScanModal">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 7V5a2 2 0 012-2h2M20 7V5a2 2 0 00-2-2h-2M4 17v2a2 2 0 002 2h2M20 17v2a2 2 0 01-2 2h-2M8 7h.01M8 17h.01M16 7h.01M16 17h.01"/></svg>
                Scan QR/Barcode
            </button>
            <button class="btn btn-primary" id="openCreateModal" {{ $canEditProducts ? '' : 'disabled aria-disabled="true" style="opacity:.55;cursor:not-allowed;"' }}>
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                Add Product
            </button>
        </div>
    </div>

    <div class="table-wrap">
        <table class="pcm-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>SKU (Barcode)</th>
                    <th>Category</th>
                    <th>Selling Price</th>
                    <th>Discount</th>
                    <th>Final Price</th>
                    <th>Stock Qty</th>
                    <th>Expiry Date</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                <tr>
                    <td>{{ ($products->currentPage()-1)*15 + $loop->iteration }}</td>
                    <td><strong>{{ $product->name }}</strong></td>
                    <td><code style="background:rgba(255,255,255,.05); padding:2px 6px; border-radius:4px; font-size:11px;">{{ $product->sku }}</code></td>
                    <td>{{ $product->category->name ?? 'Uncategorized' }}</td>
                    <td>Tsh {{ number_format($product->selling_price, 0) }}</td>
                    <td>
                        @if($product->discount_type !== 'none')
                            <span class="badge badge-warning">{{ $product->discount_value }}{{ $product->discount_type === 'percentage' ? '%' : '' }} off</span>
                        @else
                            <span style="color:var(--text-muted);">None</span>
                        @endif
                    </td>
                    <td><strong>Tsh {{ number_format($product->final_price, 0) }}</strong></td>
                    <td>
                        <span class="badge {{ $product->quantity < 5 ? 'badge-danger' : 'badge-success' }}">
                            {{ $product->quantity }} units
                        </span>
                    </td>
                    <td>
                        @if($product->expiry_date)
                            @php
                                try {
                                    $expiry = \Carbon\Carbon::parse($product->expiry_date);
                                    $daysLeft = (int) now()->diffInDays($expiry, false);
                                } catch (\Exception $e) {
                                    $expiry = null;
                                    $daysLeft = null;
                                }
                            @endphp
                            @if($expiry)
                                <span style="color: {{ ($daysLeft !== null && $daysLeft <= 5) ? 'var(--danger)' : (($daysLeft !== null && $daysLeft <= 30) ? 'var(--warning)' : 'inherit') }};">
                                    {{ $expiry->format('Y-m-d') }}
                                </span>
                            @else
                                <span style="color:var(--text-muted);">Invalid date</span>
                            @endif
                        @else
                            <span style="color:var(--text-muted);">—</span>
                        @endif
                    </td>
                    <td>
                        <span class="badge {{ $product->status === 'active' ? 'badge-success' : 'badge-danger' }}">
                            {{ ucfirst($product->status) }}
                        </span>
                    </td>
                    <td>
                        <div class="flex-gap">
                            @if($canEditProducts)
                                <button class="btn btn-xs btn-secondary editBtn" data-id="{{ $product->id }}">Edit</button>
                            @else
                                <span class="badge badge-gray">View only</span>
                            @endif
                            @if($canDeleteProducts)
                                <form method="POST" action="{{ route('manager.product.destroy', $product->id) }}" onsubmit="return confirm('Are you sure you want to delete this product?');" style="display:inline;">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-xs btn-danger">Delete</button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="12" style="text-align:center; padding:30px 20px; color:var(--text-muted);">
                        No products registered yet. Click "Add Product" or upload a CSV file to register items.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <!-- Pagination intentionally removed for a cleaner product list -->
     @if($products->hasPages())
<div class="product-pagination">

    <div style="display:flex;align-items:center;justify-content:space-between;width:100%;flex-wrap:wrap;gap:12px;">

        <div style="font-size:13px;color:var(--text-secondary);">
            Showing
            <strong>{{ $products->firstItem() }}</strong>
            to
            <strong>{{ $products->lastItem() }}</strong>
            of
            <strong>{{ $products->total() }}</strong>
            products
        </div>

        {{ $products->appends(request()->query())->onEachSide(1)->links('pagination::bootstrap-4') }}

    </div>

</div>
@endif
</div>

<!-- Modal Dialog -->
<div class="modal-overlay" id="productModal">
    <div class="modal-card" id="modalContent">
        <!-- Injected via AJAX -->
    </div>
</div>

<div class="modal-overlay" id="duplicateConfirmModal">
    <div class="modal-card">
        <div class="product-form-header">
            <div>
                <h3 class="product-form-title">Duplicate SKU Detected</h3>
                <p class="product-form-note">Some SKUs already exist in the system. Choose whether to update existing records or skip duplicate items.</p>
            </div>
            <button type="button" class="close-modal" id="closeDuplicateModal">✕</button>
        </div>
        <div style="margin-bottom:18px;">
            <div class="form-label">Existing SKUs found in upload</div>
            <ul id="duplicateSkuList" style="margin:10px 0 0 0;padding-left:18px;color:var(--text-secondary);"></ul>
        </div>
        <div class="modal-actions" style="justify-content:flex-end;">
            <button type="button" class="btn btn-secondary" id="skipDuplicateImport">Skip Duplicates</button>
            <button type="button" class="btn btn-primary" id="updateDuplicateImport">Update Existing Products</button>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    const modal = document.getElementById('productModal');
    const modalContent = document.getElementById('modalContent');
    const openBtn = document.getElementById('openCreateModal');
    const searchBox = document.getElementById('searchBox');

    openBtn.addEventListener('click', () => loadForm('{{ route('manager.product.create') }}'));

    // Bind edit buttons
    function bindEditButtons() {
        document.querySelectorAll('.editBtn').forEach(btn => {
            btn.removeEventListener('click', handleEditClick);
            btn.addEventListener('click', handleEditClick);
        });
    }

    function handleEditClick(e) {
        const id = e.currentTarget.dataset.id;
        loadForm(`{{ url('manager/product') }}/${id}/edit`);
    }

    function bindCategoryModalEvents(container) {
        const openBtn = container.querySelector('#openCategoryBtn');
        const categoryModal = container.querySelector('#categoryModal');
        const closeCategoryModal = container.querySelector('#closeCategoryModal');
        const saveBtn = container.querySelector('#saveCategoryBtn');

        if (!categoryModal) {
            return;
        }

        if (openBtn) {
            openBtn.addEventListener('click', () => categoryModal.classList.add('active'));
        }

        if (closeCategoryModal) {
            closeCategoryModal.addEventListener('click', () => categoryModal.classList.remove('active'));
        }

        if (saveBtn) {
            saveBtn.addEventListener('click', async () => {
                const nameInput = container.querySelector('#newCategoryName');
                const descriptionInput = container.querySelector('#newCategoryDescription');
                const name = nameInput?.value.trim();
                const description = descriptionInput?.value.trim();

                if (!name) {
                    alert('Category name is required');
                    return;
                }

                try {
                    const res = await fetch('{{ route('manager.category.store') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        body: JSON.stringify({ name, description })
                    });

                    if (!res.ok) {
                        const err = await res.json().catch(() => null);
                        alert((err && err.message) ? err.message : 'Failed to create category');
                        return;
                    }

                    const data = await res.json();
                    const select = container.querySelector('select[name="product_category_id"]');
                    if (select) {
                        const option = document.createElement('option');
                        option.value = data.id;
                        option.text = data.name;
                        option.selected = true;
                        select.appendChild(option);
                    }

                    categoryModal.classList.remove('active');
                    if (nameInput) nameInput.value = '';
                    if (descriptionInput) descriptionInput.value = '';
                } catch (error) {
                    console.error(error);
                    alert('Network error while creating category.');
                }
            });
        }
    }

    function loadForm(url) {
        fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
            .then(res => res.text())
            .then(html => {
                modalContent.innerHTML = html;
                modal.classList.add('active');
                
                // Re-bind close buttons for the main product modal only
                modalContent.querySelectorAll('.product-form-card .close-modal').forEach(cBtn => {
                    cBtn.addEventListener('click', () => modal.classList.remove('active'));
                });

                bindCategoryModalEvents(modalContent);
            })
            .catch(err => {
                alert('Failed to load product form: ' + err);
            });
    }

    bindEditButtons();

    const scanButton = document.getElementById('openScanModal');
    let requestScanFocus = false;
    let qrScanner = null;

    if (scanButton) {
        scanButton.addEventListener('click', () => {
            // Load scanner library and open modal with scanner
            if (!window.Html5QrcodeScanner) {
                const script = document.createElement('script');
                script.src = 'https://cdnjs.cloudflare.com/ajax/libs/html5-qrcode/2.3.8/html5-qrcode.min.js';
                script.onload = () => loadFormWithScanner('{{ route('manager.product.create') }}');
                document.head.appendChild(script);
            } else {
                loadFormWithScanner('{{ route('manager.product.create') }}');
            }
        });
    }

    function loadFormWithScanner(url) {
        fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
            .then(res => res.text())
            .then(html => {
                // Inject scanner container at top of form
                html = '<div id="qr-scanner-container" style="width:100%;max-width:400px;margin:0 auto 20px;"><div id="qr-scanner" style="width:100%;"></div></div>' + html;
                modalContent.innerHTML = html;
                modal.classList.add('active');
                
                // Initialize QR scanner responsively
                if (window.Html5QrcodeScanner) {
                    try {
                        const viewportMin = Math.min(window.innerWidth || 320, window.innerHeight || 480);
                        const qrboxSize = Math.min(320, Math.max(160, Math.floor(viewportMin * 0.6)));

                        qrScanner = new Html5QrcodeScanner(
                            'qr-scanner',
                            { fps: 15, qrbox: qrboxSize, rememberLastUsedCamera: true },
                            false
                        );

                        qrScanner.render(
                            (decodedText) => {
                                const skuInput = modalContent.querySelector('input[name="sku"]');
                                if (skuInput) {
                                    skuInput.value = decodedText.trim();
                                    skuInput.focus();
                                }
                                // Stop scanner after successful scan
                                try { if (qrScanner) { qrScanner.clear(); qrScanner = null; } } catch(e) {}
                                const scanContainer = document.getElementById('qr-scanner-container');
                                if (scanContainer) scanContainer.remove();
                            },
                            (error) => {
                                // ignore intermittent scan errors
                            }
                        );
                    } catch (e) {
                        console.error('QR init error', e);
                    }
                }
                
                // Re-bind close buttons
                modalContent.querySelectorAll('.product-form-card .close-modal').forEach(cBtn => {
                    cBtn.addEventListener('click', () => {
                        if (qrScanner) {
                            qrScanner.clear();
                            qrScanner = null;
                        }
                        modal.classList.remove('active');
                    });
                });

                bindCategoryModalEvents(modalContent);
            })
            .catch(err => {
                alert('Failed to load product form: ' + err);
            });
    }

    const duplicateModal = document.getElementById('duplicateConfirmModal');
    const duplicateSkuList = document.getElementById('duplicateSkuList');
    const closeDuplicateModal = document.getElementById('closeDuplicateModal');
    const skipDuplicateImport = document.getElementById('skipDuplicateImport');
    const updateDuplicateImport = document.getElementById('updateDuplicateImport');
    const importForm = document.getElementById('productImportForm');
    const csvFileInput = document.getElementById('csvFileInput');
    const updateExistingInput = document.getElementById('updateExistingInput');
    let pendingImportEvent = null;

    function parseCsvLine(line) {
        const values = [];
        let current = '';
        let inQuotes = false;
        for (let i = 0; i < line.length; i++) {
            const char = line[i];
            if (char === '"') {
                if (inQuotes && line[i + 1] === '"') {
                    current += '"';
                    i++;
                } else {
                    inQuotes = !inQuotes;
                }
            } else if (char === ',' && !inQuotes) {
                values.push(current);
                current = '';
            } else {
                current += char;
            }
        }
        values.push(current);
        return values.map(value => value.trim().replace(/^"|"$/g, '').replace(/""/g, '"'));
    }

    function showDuplicateModal(duplicates) {
        duplicateSkuList.innerHTML = duplicates.map(sku => `<li>${sku}</li>`).join('');
        updateExistingInput.value = '0';
        duplicateModal.classList.add('active');
    }

    function hideDuplicateModal() {
        duplicateModal.classList.remove('active');
    }

    closeDuplicateModal.addEventListener('click', hideDuplicateModal);
    skipDuplicateImport.addEventListener('click', () => {
        updateExistingInput.value = '0';
        hideDuplicateModal();
        if (pendingImportEvent) {
            pendingImportEvent.target.submit();
            pendingImportEvent = null;
        }
    });

    updateDuplicateImport.addEventListener('click', () => {
        updateExistingInput.value = '1';
        hideDuplicateModal();
        if (pendingImportEvent) {
            pendingImportEvent.target.submit();
            pendingImportEvent = null;
        }
    });

    importForm.addEventListener('submit', (event) => {
        if (!csvFileInput || !csvFileInput.files.length) {
            return;
        }

        event.preventDefault();
        const file = csvFileInput.files[0];
        const reader = new FileReader();

        reader.onload = async function () {
            const content = reader.result;
            const lines = content.split(/\r?\n/).filter(line => line.trim() !== '');
            if (lines.length < 2) {
                pendingImportEvent = event;
                importForm.submit();
                return;
            }
            const header = parseCsvLine(lines[0].toLowerCase());
            const skuIndex = header.indexOf('sku');
            if (skuIndex === -1) {
                alert('The CSV file must include a SKU column.');
                return;
            }
            const skus = lines.slice(1).map(line => parseCsvLine(line)[skuIndex]).filter(Boolean).map(value => value.trim());
            if (skus.length === 0) {
                pendingImportEvent = event;
                importForm.submit();
                return;
            }

            try {
                const response = await fetch('{{ route('manager.product.check-skus') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({ skus })
                });
                const data = await response.json();
                if (data.duplicates && data.duplicates.length > 0) {
                    pendingImportEvent = event;
                    showDuplicateModal(data.duplicates);
                    return;
                }
                importForm.submit();
            } catch (err) {
                console.error(err);
                alert('Unable to validate duplicate SKUs before import. Please try again.');
            }
        };

        reader.readAsText(file);
    });

    // AJAX client-side searching
    let timeout;
    searchBox.addEventListener('input', () => {
        clearTimeout(timeout);
        timeout = setTimeout(() => {
            const q = searchBox.value;
            fetch(`{{ route('manager.product.search') }}?q=${encodeURIComponent(q)}`)
                .then(r => r.json())
                .then(data => {
                    const tbody = document.querySelector('tbody');
                    if (data.length === 0) {
                        tbody.innerHTML = `<tr><td colspan="12" style="text-align:center; padding:30px 20px; color:var(--text-muted);">No products found matching "${q}"</td></tr>`;
                        return;
                    }
                    tbody.innerHTML = data.map((p, i) => `
                        <tr>
                            <td>${i + 1}</td>
                            <td><strong>${p.name}</strong></td>
                            <td><code style="background:rgba(255,255,255,.05); padding:2px 6px; border-radius:4px; font-size:11px;">${p.sku}</code></td>
                            <td>${p.category || 'Uncategorized'}</td>
                            <td>Tsh ${p.purchase_price ? parseFloat(p.purchase_price).toFixed(0) : '0'}</td>
                            <td>Tsh ${p.selling_price ? parseFloat(p.selling_price).toFixed(0) : '0'}</td>
                            <td>
                                ${p.discount_type !== 'none' ? `<span class="badge badge-warning">${p.discount_value}${p.discount_type === 'percentage' ? '%' : ''} off</span>` : '<span style="color:var(--text-muted);">None</span>'}
                            </td>
                            <td><strong>Tsh ${p.final_price ? parseFloat(p.final_price).toFixed(0) : '0'}</strong></td>
                            <td>
                                <span class="badge ${p.quantity < 5 ? 'badge-danger' : 'badge-success'}">${p.quantity} units</span>
                            </td>
                            <td>—</td>
                            <td>
                                <span class="badge ${p.status === 'active' ? 'badge-success' : 'badge-danger'}">${p.status}</span>
                            </td>
                            <td>
                                <div class="flex-gap">
                                    <button class="btn btn-xs btn-secondary editBtn" data-id="${p.id}">Edit</button>
                                    <form method="POST" action="{{ url('manager/product') }}/${p.id}" onsubmit="return confirm('Are you sure you want to delete this product?');" style="display:inline;">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-xs btn-danger">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    `).join('');
                    bindEditButtons();
                })
                .catch(err => console.error('Search request failed:', err));
        }, 250);
    });

    const perPageSelect = document.getElementById('perPageSelect');

if (perPageSelect) {
    perPageSelect.addEventListener('change', function () {

        const url = new URL(window.location.href);

        url.searchParams.set('per_page', this.value);
        url.searchParams.set('page', 1);

        window.location.href = url.toString();
    });
}
</script>

@endsection
