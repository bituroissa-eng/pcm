@extends('layouts.pcm')

@section('title', 'PCM - Point of Sale')
@section('page_title', 'Point of Sale')
@section('page_subtitle', 'Scan products, manage cart, and complete checkout')

@section('content')
@php $canEditPos = auth()->user()->hasPagePermission('pos.index', 'edit'); @endphp
<style>
    /* ===== POS LAYOUT — professional inventory system ===== */
    .pos-layout { display: grid; grid-template-columns: 1fr 1fr; gap: 18px; max-width: 1400px; margin: 0 auto; padding: 8px; height: calc(100vh - 100px); }

    /* --- Products panel (left) --- */
    .pos-products-panel { display: flex; flex-direction: column; background: var(--bg-secondary); border: 1px solid var(--border); border-radius: 14px; overflow: hidden; }
    .panel-header { padding: 16px 20px; border-bottom: 1px solid var(--border); background: rgba(255,255,255,0.02); display: flex; justify-content: space-between; align-items: center; }
    .panel-header h3 { font-size: 16px; font-weight: 700; margin: 0 0 4px 0; color: var(--text-primary); }
    .paneEmpty cart state */
    .empty-cart-label { text-align: center; color: var(--text-secondary); padding: 40px 24px; display: flex; flex-direction: column; align-items: center; justify-content: center; flex: 1; min-height: 250px; }
    .empty-cart-label svg { opacity: 0.15; margin-bottom: 16px; }
    .empty-cart-label p { font-size: 14px; line-height: 1.6; max-width: 280px; margin: 0; }

    /* Individual cart item — inventory row style */
    @keyframes cartItemSlideIn { from { opacity: 0; transform: translateX(16px); } to { opacity: 1; transform: translateX(0); } }
    .pos-cart-item { display: grid; grid-template-columns: 32px 1fr 130px 100px 36px; gap: 8px; align-items: center; background: var(--bg-card); border: 1px solid var(--border); border-radius: 10px; padding: 14px 16px; transition: all 0.2s ease; animation: cartItemSlideIn 0.25s ease-out; }
    .pos-cart-item:hover { border-color: var(--accent); background: rgba(99,102,241,0.04); box-shadow: 0 2px 12px rgba(0,0,0,0.08); }

    .cart-item-num { font-size: 11px; font-weight: 700; color: var(--text-secondary); background: rgba(255,255,255,0.06); width: 28px; height: 28px; border-radius: 6px; display: flex; align-items: center; justify-content: center; }
    .cart-item-info { min-width: 0; }
    .cart-item-info strong { display: block; color: var(--text-primary); font-size: 14px; font-weight: 600; margin-bottom: 2px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .cart-item-info .cart-item-meta { display: flex; align-items: center; gap: 8px; }
    .cart-item-sku { font-size: 10px; background: rgba(99,102,241,0.12); color: var(--accent); padding: 2px 7px; border-radius: 4px; font-weight: 600; letter-spacing: 0.3px; }
    .cart-item-unit-price { font-size: 11px; color: var(--text-secondary); }

    /* Quantity controls — larger and more usable */
    .quantity-control { display: flex; align-items: center; border: 1px solid var(--border); border-radius: 8px; background: var(--bg-secondary); overflow: hidden; }
    .qty-btn { background: transparent; border: none; color: var(--text-primary); width: 32px; height: 32px; cursor: pointer; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 16px; transition: all 0.15s; }
    .qty-btn:hover { background: var(--accent); color: #fff; }
    .cart-qty-input { width: 42px; height: 32px; border: none; border-left: 1px solid var(--border); border-right: 1px solid var(--border); background: rgba(255,255,255,0.04); color: var(--text-primary); text-align: center; font-size: 14px; font-weight: 600; outline: none; }
    .cart-qty-input::-webkit-outer-spin-button, .cart-qty-input::-webkit-inner-spin-button { -webkit-appearance: none; margin: 0; }

    .item-subtotal { font-weight: 700; color: var(--accent); text-align: right; font-size: 14px; white-space: nowrap; }

    .btn-icon { background: transparent; border: none; color: var(--text-secondary); cursor: pointer; display: flex; align-items: center; justify-content: center; padding: 7px; border-radius: 8px; transition: all 0.2s; }
    .btn-icon:hover { background: rgba(239,68,68,0.12); color: var(--danger); }

    /* Cart footer — checkout summary area */
    .pos-cart-footer { padding: 18px 20px; border-top: 2px solid var(--border); background: linear-gradient(180deg, rgba(255,255,255,0.02), rgba(255,255,255,0.00)); display: flex; flex-direction: column; gap: 14px; }
    .form-group { display: flex; flex-direction: column; gap: 4px; }
    .form-label { font-size: 11px; font-weight: 600; color: var(--text-secondary); text-transform: uppercase; letter-spacing: 0.5px; }
    .form-input { padding: 9px 12px; border: 1px solid var(--border); border-radius: 8px; background: var(--bg-card); color: var(--text-primary); font-size: 13px; }
    .form-input:focus { outline: none; border-color: var(--accent); box-shadow: 0 0 0 3px rgba(99,102,241,0.15); }
    .cart-summary { background: rgba(255,255,255,0.03); border: 1px solid var(--border); border-radius: 10px; padding: 14px 16px; }
    .summary-row { display: flex; justify-content: space-between; font-size: 13px; padding: 7px 0; color: var(--text-secondary); }
    .summary-row.total { color: var(--text-primary); font-weight: 800; font-size: 16px; border-top: 2px solid var(--border); padding-top: 10px; margin-top: 6px; }
    .btn-lg { padding: 14px; font-size: 14px; font-weight: 700; width: 100%; border-radius: 10px; letter-spacing: 0.3px; }
    .split-inputs { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
l-subtitle { font-size: 12px; color: var(--text-secondary); margin: 0; }
    .product-search-bar { padding: 12px 16px; border-bottom: 1px solid var(--border); }
    .product-search-bar input { width: 100%; padding: 10px 14px; border: 1px solid var(--border); border-radius: 8px; background: var(--bg-card); color: var(--text-primary); font-size: 14px; }
    .product-search-bar input:focus { outline: none; border-color: var(--accent); box-shadow: 0 0 0 3px rgba(99,102,241,0.15); }
    .pos-products-table { width: 100%; border-collapse: collapse; font-size: 13px; }
    .pos-products-table thead { position: sticky; top: 0; background: var(--bg-secondary); z-index: 2; }
    .pos-products-table th { padding: 12px 16px; text-align: left; font-weight: 600; color: var(--text-secondary); border-bottom: 2px solid var(--border); font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px; }
    .pos-products-table td { padding: 12px 16px; border-bottom: 1px solid var(--border-light); }
    .pos-products-table tr:hover { background: rgba(99,102,241,0.04); }
    .pos-products-table .btn { padding: 6px 14px; font-size: 12px; }
    .products-table-wrap { flex: 1; overflow-y: auto; min-height: 0; }
    .pagination-controls { padding: 12px 16px; border-top: 1px solid var(--border); display: flex; gap: 8px; justify-content: center; }
    .pagination-controls .btn { padding: 8px 14px; font-size: 13px; }

 /* --- Cart panel (right) --- */
.pos-cart-panel {
    display: flex;
    flex-direction: column;
    background: var(--bg-secondary);
    border: 1px solid var(--border);
    border-radius: 14px;
    overflow: hidden;

    height: 100%;
    min-height: 650px;
}

/* Header */
.cart-panel-header {
    padding: 14px 18px;
    border-bottom: 1px solid var(--border);
    background: linear-gradient(
        135deg,
        rgba(99,102,241,0.08),
        rgba(139,92,246,0.06)
    );

    display: flex;
    justify-content: space-between;
    align-items: center;

    flex-shrink: 0;
}

.cart-panel-header h3 {
    font-size: 16px;
    font-weight: 700;
    margin: 0;

    color: var(--text-primary);

    display: flex;
    align-items: center;
    gap: 8px;
}

.cart-panel-header .cart-badge {
    background: var(--accent);
    color: #fff;

    min-width: 28px;
    height: 28px;

    display: flex;
    align-items: center;
    justify-content: center;

    border-radius: 999px;

    font-size: 12px;
    font-weight: 700;
}

/* Column Header */
.cart-col-header {
    display: grid;
    grid-template-columns: 35px 1fr 120px 100px 35px;

    gap: 10px;
    align-items: center;

    padding: 10px 16px;

    border-bottom: 1px solid var(--border);

    background: rgba(255,255,255,0.03);

    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .8px;

    color: var(--text-secondary);

    flex-shrink: 0;
}

/* Cart Items Area */
.pos-cart-items {
    flex: 1;
    min-height: 0;

    overflow-y: auto;

    padding: 10px;

    display: flex;
    flex-direction: column;
    gap: 8px;
}

.pos-cart-items::-webkit-scrollbar {
    width: 6px;
}

.pos-cart-items::-webkit-scrollbar-thumb {
    background: rgba(255,255,255,0.15);
    border-radius: 999px;
}

.pos-cart-items::-webkit-scrollbar-track {
    background: transparent;
}

/* Empty Cart */
.empty-cart-label {
    flex: 1;

    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;

    text-align: center;

    color: var(--text-secondary);

    min-height: 250px;
}

.empty-cart-label svg {
    opacity: .15;
    margin-bottom: 12px;
}

.empty-cart-label p {
    margin: 0;
    max-width: 260px;
    line-height: 1.5;
}

/* Animation */
@keyframes cartItemSlideIn {
    from {
        opacity: 0;
        transform: translateY(8px);
    }

    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Cart Item */
.pos-cart-item {
    display: grid;
    grid-template-columns: 35px 1fr 120px 100px 35px;

    gap: 10px;
    align-items: center;

    background: var(--bg-card);

    border: 1px solid var(--border);
    border-radius: 10px;

    padding: 12px 14px;

    transition: all .2s ease;
    animation: cartItemSlideIn .25s ease-out;
}

.pos-cart-item:hover {
    border-color: var(--accent);
    background: rgba(99,102,241,0.04);
}

/* Number */
.cart-item-num {
    width: 28px;
    height: 28px;

    display: flex;
    align-items: center;
    justify-content: center;

    border-radius: 6px;

    background: rgba(255,255,255,0.05);

    color: var(--text-secondary);

    font-size: 11px;
    font-weight: 700;
}

/* Product */
.cart-item-info {
    min-width: 0;
}

.cart-item-info strong {
    display: block;

    color: var(--text-primary);

    font-size: 14px;
    font-weight: 700;

    margin-bottom: 4px;

    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.cart-item-meta {
    display: flex;
    align-items: center;
    gap: 6px;
}

.cart-item-sku {
    background: rgba(99,102,241,.12);
    color: var(--accent);

    padding: 2px 6px;

    border-radius: 4px;

    font-size: 10px;
    font-weight: 600;
}

.cart-item-unit-price {
    font-size: 11px;
    color: var(--text-secondary);
}

/* Quantity */
.quantity-control {
    display: flex;
    align-items: center;

    border: 1px solid var(--border);
    border-radius: 8px;

    overflow: hidden;

    background: var(--bg-secondary);
}

.qty-btn {
    width: 30px;
    height: 30px;

    border: none;

    background: transparent;
    color: var(--text-primary);

    cursor: pointer;

    font-size: 16px;
    font-weight: 700;

    transition: .15s;
}

.qty-btn:hover {
    background: var(--accent);
    color: #fff;
}

.cart-qty-input {
    width: 42px;
    height: 30px;

    border: none;
    border-left: 1px solid var(--border);
    border-right: 1px solid var(--border);

    text-align: center;

    background: rgba(255,255,255,.04);

    color: var(--text-primary);

    font-size: 13px;
    font-weight: 700;

    outline: none;
}

/* Subtotal */
.item-subtotal {
    text-align: right;

    white-space: nowrap;

    color: var(--accent);

    font-size: 14px;
    font-weight: 700;
}

/* Remove */
.btn-icon {
    width: 30px;
    height: 30px;

    border: none;
    border-radius: 6px;

    background: transparent;

    color: var(--text-secondary);

    cursor: pointer;

    display: flex;
    align-items: center;
    justify-content: center;

    transition: .2s;
}

.btn-icon:hover {
    background: rgba(239,68,68,.12);
    color: var(--danger);
}

/* Footer */
.pos-cart-footer {
    padding: 10px 14px;

    border-top: 1px solid var(--border);

    background: var(--bg-secondary);

    display: flex;
    flex-direction: column;
    gap: 8px;

    flex-shrink: 0;
}

/* Forms */
.form-group {
    display: flex;
    flex-direction: column;
    gap: 4px;
}

.form-label {
    font-size: 11px;
    font-weight: 600;

    color: var(--text-secondary);

    text-transform: uppercase;
}

.form-input {
    height: 38px;

    padding: 0 10px;

    border: 1px solid var(--border);
    border-radius: 8px;

    background: var(--bg-card);
    color: var(--text-primary);
}

/* Summary */
.cart-summary {
    background: rgba(255,255,255,.03);

    border: 1px solid var(--border);
    border-radius: 8px;

    padding: 8px 10px;
}

.summary-row {
    display: flex;
    justify-content: space-between;

    padding: 3px 0;

    font-size: 12px;

    color: var(--text-secondary);
}

.summary-row.total {
    margin-top: 6px;
    padding-top: 8px;

    border-top: 1px solid var(--border);

    color: var(--text-primary);

    font-size: 15px;
    font-weight: 800;
}

/* Checkout Button */
.btn-lg {
    width: 100%;
    height: 44px;

    padding: 0;

    border-radius: 8px;

    font-size: 14px;
    font-weight: 700;
}
    /* 
    /* Modals */
    .modal-overlay { display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.5); z-index: 1000; }
    .modal-overlay.active { display: flex; align-items: center; justify-content: center; }
    .modal-content { background: var(--bg-secondary); border: 1px solid var(--border); border-radius: 14px; width: 90%; max-width: 700px; max-height: 80vh; display: flex; flex-direction: column; }
    .modal-header { padding: 16px 20px; border-bottom: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center; }
    .modal-header h3 { margin: 0; font-size: 16px; color: var(--text-primary); }
    .modal-close { background: none; border: none; font-size: 24px; color: var(--text-secondary); cursor: pointer; }
    .iframe-wrapper { flex: 1; overflow: auto; }
    .iframe-wrapper iframe { width: 100%; height: 100%; border: none; }
    .modal-actions { padding: 16px; border-top: 1px solid var(--border); display: flex; gap: 10px; justify-content: flex-end; }
    .modal-actions .btn { padding: 10px 16px; font-size: 12px; }

    /* Responsive */
    @media (max-width: 1200px) { .pos-layout { grid-template-columns: 1fr 1fr; } }
    @media (max-width: 992px) {
        .pos-layout { grid-template-columns: 1fr; height: auto; }
        .pos-cart-panel { order: -1; min-height: 500px; }
        .pos-cart-item { grid-template-columns: 28px 1fr 110px 80px 32px; gap: 6px; padding: 12px; }
        .cart-col-header { grid-template-columns: 28px 1fr 110px 80px 32px; gap: 6px; padding: 8px 16px; }
    }
    @media (max-width: 600px) {
        .pos-cart-item { grid-template-columns: 1fr auto; gap: 8px; }
        .cart-col-header { display: none; }
        .cart-item-num { display: none; }
    }
</style>

<div class="pos-layout">
    <section class="pos-products-panel">
        <div class="panel-header">
            <div>
                <h3>Product Catalog</h3>
                <p class="panel-subtitle">Search products by name or SKU, then add them to the checkout cart.</p>
                @unless($canEditPos)
                    <p class="panel-subtitle" style="margin-top:8px;color:var(--danger);">Your current category can review POS items but cannot complete checkout.</p>
                @endunless
            </div>
            <button type="button" class="btn btn-secondary btn-sm" id="posOpenScanModal">Scan Barcode / QR</button>
        </div>

        <div class="product-search-bar">
            <input type="text" id="posProductSearch" class="form-input" placeholder="Search product by name or SKU...">
        </div>

        @if($products->isEmpty())
            <div class="empty-state">
                <p>No products found. Please add stock items to the inventory.</p>
            </div>
        @else
            <table class="pos-products-table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>SKU</th>
                        <th>Stock</th>
                        <th>Price</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody id="posProductGrid">
                    @foreach($products as $prod)
                        <tr class="product-item" data-id="{{ $prod->id }}" data-name="{{ $prod->name }}" data-sku="{{ $prod->sku }}" data-price="{{ $prod->final_price }}" data-stock="{{ $prod->quantity }}">
                            <td>{{ $prod->name }}</td>
                            <td>{{ $prod->sku }}</td>
                            <td><span class="badge badge-info">{{ $prod->quantity }}</span></td>
                            <td>Tsh {{ number_format($prod->final_price, 0) }}</td>
                            <td>
                                <button type="button" class="btn btn-primary btn-sm" onclick="event.stopPropagation(); addToPosCart({{ $prod->id }})" {{ $canEditPos ? '' : 'disabled' }}>
                                    {{ $canEditPos ? 'Add' : 'View' }}
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif

        @if($products->hasPages())
            <div class="pagination-controls">
                @if($products->previousPageUrl())
                    <a href="{{ $products->previousPageUrl() }}" class="btn btn-secondary">&larr; Previous</a>
                @endif
                @if($products->nextPageUrl())
                    <a href="{{ $products->nextPageUrl() }}" class="btn btn-primary">Next &rarr;</a>
                @endif
            </div>
        @endif
    </section>

    <aside class="pos-cart-panel">
        <div class="cart-panel-header">
            <h3>
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z"/></svg>
                Checkout Cart
            </h3>
            <span class="cart-badge" id="posItemCount">0</span>
        </div>

        <!-- Table-style column headers -->
        <div class="cart-col-header" id="cartColHeader" style="display:none;">
            <span>#</span>
            <span>Product</span>
            <span>Quantity</span>
            <span>Subtotal</span>
            <span></span>
        </div>

        <div class="pos-cart-items" id="posCartList">
            <div class="empty-cart-label" id="emptyCartLabel">
                <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z"/>
                </svg>
                <p>Your cart is empty.<br><strong>Click "Add"</strong> on a product to start building your order.</p>
            </div>
        </div>

        <div class="pos-cart-footer">
            <div class="form-group">
                <label class="form-label">Discount</label>
                <input type="number" id="pos_discount" class="form-input" value="0.00" step="0.01" oninput="recalcPosTotals()">
            </div>

            <div class="cart-summary">
                <div class="summary-row">
                    <span>Subtotal</span>
                    <span id="posSubtotal">Tsh 0.00</span>
                </div>
                <div class="summary-row">
                    <span>Discount</span>
                    <span id="posDiscountLabel">-Tsh 0.00</span>
                </div>
                <div class="summary-row total">
                    <span>Grand Total</span>
                    <span id="posGrandTotal">Tsh 0.00</span>
                </div>
            </div>

            <button type="button" class="btn btn-primary btn-lg" onclick="checkoutPos()" {{ $canEditPos ? '' : 'disabled' }}>
                {{ $canEditPos ? 'Checkout Order' : 'Checkout Disabled' }}
            </button>
        </div>
    </aside>
</div>

<div id="receiptModal" class="modal-overlay" onclick="closeReceiptModal()">
    <div class="modal-content glass" onclick="event.stopPropagation()">
        <div class="modal-header">
            <h3>Disbursement Receipt</h3>
            <button class="modal-close" onclick="closeReceiptModal()">&times;</button>
        </div>
        <div class="iframe-wrapper">
            <iframe id="receiptFrame"></iframe>
        </div>
        <div class="modal-actions">
            <button class="btn btn-primary" onclick="printReceiptFrame()">Print Receipt</button>
            <button class="btn btn-secondary" onclick="closeReceiptModal()">Close</button>
        </div>
    </div>
</div>

<!-- Confirmation Modal -->
<div id="posConfirmModal" class="modal-overlay" style="display:none;" onclick="closePosConfirm()">
    <div class="modal-content glass" onclick="event.stopPropagation()">
        <div class="modal-header">
            <h3>Confirm Checkout</h3>
            <button class="modal-close" onclick="closePosConfirm()">&times;</button>
        </div>
        <div style="padding:20px;">
            <p>Are you sure you want to checkout?</p>
        </div>
        <div class="modal-actions">
            <button class="btn btn-secondary" onclick="closePosConfirm()">No, Cancel</button>
            <button class="btn btn-primary" onclick="confirmCheckoutProceed()">Yes, Checkout</button>
        </div>
    </div>
</div>

<!-- Success Modal -->
<div id="posSuccessModal" class="modal-overlay" style="display:none;" onclick="closePosSuccess()">
    <div class="modal-content glass" onclick="event.stopPropagation()">
        <div class="modal-header">
            <h3>Checkout Successful</h3>
            <button class="modal-close" onclick="closePosSuccess()">&times;</button>
        </div>
        <div style="padding:20px;">
            <p>Items Sold successfully.</p>
        </div>
        <div class="modal-actions">
            <button class="btn btn-secondary" onclick="closePosSuccess()">Close</button>
            <button class="btn btn-primary" id="previewReceiptBtn">Preview Receipt</button>
            <button class="btn btn-primary" id="printReceiptBtn">Print Receipt</button>
        </div>
    </div>
</div>

<!-- Camera POS QR Scanner Modal -->
<div id="posScanModal" class="modal-overlay" style="display:none;" onclick="closePosScanner()">
    <div class="modal-content glass" onclick="event.stopPropagation()">
        <div class="modal-header">
            <h3>Scan Barcode or QR Code</h3>
            <button class="modal-close" onclick="closePosScanner()">&times;</button>
        </div>
        <div style="padding:20px; display:flex; flex-direction:column; align-items:center;">
            <div id="pos-qr-scanner" style="width:100%; max-width:400px; border-radius:12px; overflow:hidden; background:#000;"></div>
            <p style="margin-top:12px; font-size:12px; color:var(--text-secondary);">Point your camera at a barcode or QR code to scan.</p>
        </div>
        <div class="modal-actions">
            <button class="btn btn-secondary" onclick="closePosScanner()">Close</button>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    let posCart = [];

    document.addEventListener('DOMContentLoaded', () => {
        renderPosCart();
    });

    // Filter products list based on typing
    const posProductSearch = document.getElementById('posProductSearch');
    if (posProductSearch) {
        posProductSearch.addEventListener('keyup', () => {
            const query = posProductSearch.value.toLowerCase();
            const items = document.querySelectorAll('.product-item');
            items.forEach(item => {
                const name = item.dataset.name.toLowerCase();
                const sku = item.dataset.sku.toLowerCase();
                item.style.display = (name.includes(query) || sku.includes(query)) ? '' : 'none';
            });
        });
    }

    // Add product to POS checkout cart
    function addToPosCart(id) {
        const itemEl = document.querySelector(`.product-item[data-id="${id}"]`);
        if (!itemEl) return;

        const maxStock = parseInt(itemEl.dataset.stock);
        if (maxStock <= 0) {
            alert('This item is out of stock!');
            return;
        }

        const existing = posCart.find(item => item.id === id);
        if (existing) {
            if (existing.qty >= maxStock) {
                alert(`Cannot exceed available stock level (${maxStock} units available)`);
                return;
            }
            existing.qty++;
        } else {
            posCart.push({
                id: id,
                name: itemEl.dataset.name,
                sku: itemEl.dataset.sku,
                price: parseFloat(itemEl.dataset.price),
                stock: maxStock,
                qty: 1
            });
        }
        renderPosCart();
    }

    function removePosCartItem(id) {
        posCart = posCart.filter(item => item.id !== id);
        renderPosCart();
    }

    function updatePosQty(id, qty) {
        const item = posCart.find(item => item.id === id);
        if (item) {
            let quantity = parseInt(qty) || 1;
            if (quantity > item.stock) {
                alert(`Only ${item.stock} units are available in stock!`);
                quantity = item.stock;
            }
            item.qty = quantity;
        }
        renderPosCart();
    }

    function renderPosCart() {
        const cartList = document.getElementById('posCartList');
        let emptyLabel = document.getElementById('emptyCartLabel');
        const itemCount = document.getElementById('posItemCount');
        const colHeader = document.getElementById('cartColHeader');

        if (!emptyLabel) {
            emptyLabel = document.createElement('div');
            emptyLabel.id = 'emptyCartLabel';
            emptyLabel.className = 'empty-cart-label';
            emptyLabel.innerHTML = `
                <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z"/>
                </svg>
                <p>Your cart is empty.<br><strong>Click "Add"</strong> on a product to start building your order.</p>
            `;
        }

        if (posCart.length === 0) {
            cartList.innerHTML = '';
            cartList.appendChild(emptyLabel);
            if (itemCount) itemCount.innerText = '0';
            if (colHeader) colHeader.style.display = 'none';
            recalcPosTotals();
            return;
        }

        // Show column header when cart has items
        if (colHeader) colHeader.style.display = 'grid';

        cartList.innerHTML = '';
        posCart.forEach((item, index) => {
            const div = document.createElement('div');
            div.className = 'pos-cart-item';
            div.innerHTML = `
                <div class="cart-item-num">${index + 1}</div>
                <div class="cart-item-info">
                    <strong>${item.name}</strong>
                    <div class="cart-item-meta">
                        <span class="cart-item-sku">${item.sku}</span>
                        <span class="cart-item-unit-price">Tsh ${item.price.toLocaleString()} ea</span>
                    </div>
                </div>
                <div class="quantity-control">
                    <button type="button" class="qty-btn" onclick="updatePosQty(${item.id}, ${item.qty - 1})">−</button>
                    <input type="number" class="cart-qty-input" value="${item.qty}" min="1" max="${item.stock}" onchange="updatePosQty(${item.id}, this.value)">
                    <button type="button" class="qty-btn" onclick="updatePosQty(${item.id}, ${item.qty + 1})">+</button>
                </div>
                <div class="item-subtotal">Tsh ${(item.price * item.qty).toLocaleString()}</div>
                <button class="btn-icon" onclick="removePosCartItem(${item.id})" title="Remove item">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                </button>
            `;
            cartList.appendChild(div);
        });

        const totalQuantity = posCart.reduce((total, item) => total + item.qty, 0);
        if (itemCount) itemCount.innerText = totalQuantity;
        recalcPosTotals();
    }

    function recalcPosTotals() {
        let subtotal = 0;
        posCart.forEach(item => {
            subtotal += item.price * item.qty;
        });

        const discount = parseFloat(document.getElementById('pos_discount').value) || 0;
        const grandTotal = Math.max(0, subtotal - discount);

        document.getElementById('posSubtotal').innerText = `Tsh ${subtotal.toFixed(2)}`;
        document.getElementById('posDiscountLabel').innerText = `-Tsh ${discount.toFixed(2)}`;
        document.getElementById('posGrandTotal').innerText = `Tsh ${grandTotal.toFixed(2)}`;
    }

    // Show confirmation first
    function checkoutPos() {
        if (posCart.length === 0) {
            alert('POS cart is empty!');
            return;
        }
        const modal = document.getElementById('posConfirmModal');
        if (modal) {
            modal.style.display = 'flex';
            modal.classList.add('active');
        }
    }

    function closePosConfirm() {
        const modal = document.getElementById('posConfirmModal');
        if (modal) {
            modal.classList.remove('active');
            modal.style.display = 'none';
        }
    }

    function closePosSuccess() {
        const modal = document.getElementById('posSuccessModal');
        if (modal) {
            modal.classList.remove('active');
            modal.style.display = 'none';
        }
    }

    async function confirmCheckoutProceed() {
        closePosConfirm();

        const discount = parseFloat(document.getElementById('pos_discount').value) || 0;
        const payload = {
            discount_amount: discount,
            shipping_fee: 0,
            tax: 0,
            cart_items: JSON.stringify(posCart)
        };

        try {
            const response = await fetch("{{ route('pos.checkout') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify(payload)
            });

            if (!response.ok) {
                // Try to parse JSON error message if available
                let msg = `Checkout request failed (status ${response.status}).`;
                try {
                    const errJson = await response.json();
                    if (errJson && errJson.message) msg = errJson.message;
                } catch (e) {
                    try {
                        const txt = await response.text();
                        if (txt) msg = txt.substring(0, 200);
                    } catch (e2) {
                        // ignore
                    }
                }
                showPosMessage(msg, 'error');
                console.error('POS checkout non-ok response', response);
                return;
            }

            const result = await response.json();
            if (result.success) {
                // Update stock locally
                posCart.forEach(item => {
                    const itemEl = document.querySelector(`.product-item[data-id="${item.id}"]`);
                    if (itemEl) {
                        const newStock = Math.max(0, item.stock - item.qty);
                        itemEl.dataset.stock = newStock;
                        const badge = itemEl.querySelector('.badge');
                        if (badge) {
                            badge.innerText = newStock;
                            badge.classList.toggle('badge-danger', newStock <= 0);
                            badge.classList.toggle('badge-info', newStock > 0);
                        }
                        const addBtn = itemEl.querySelector('button.btn-primary');
                        if (newStock <= 0) {
                            itemEl.style.opacity = '0.5';
                            if (addBtn) {
                                addBtn.disabled = true;
                                addBtn.classList.add('disabled');
                                addBtn.innerText = 'Out of stock';
                            }
                        } else if (addBtn) {
                            addBtn.disabled = false;
                            addBtn.classList.remove('disabled');
                            addBtn.innerText = 'Add';
                        }
                    }
                });

                // Save last sale id for preview/print
                window._lastPosSaleId = result.sale_id;

                // Reset cart
                posCart = [];
                renderPosCart();

                // Show non-blocking success toast and open options modal
                showPosMessage('Items Sold successfully.', 'success');

                // Show success modal with options
                const sModal = document.getElementById('posSuccessModal');
                if (sModal) {
                    sModal.style.display = 'flex';
                    sModal.classList.add('active');
                }

                // Wire up preview and print buttons
                const previewBtn = document.getElementById('previewReceiptBtn');
                const printBtn = document.getElementById('printReceiptBtn');
                if (previewBtn) previewBtn.onclick = () => {
                    const receiptFrame = document.getElementById('receiptFrame');
                    receiptFrame.src = `/pos/receipt/${window._lastPosSaleId}`;
                    document.getElementById('receiptModal').classList.add('active');
                    closePosSuccess();
                };
                if (printBtn) printBtn.onclick = () => {
                    const receiptFrame = document.getElementById('receiptFrame');
                    receiptFrame.onload = () => printReceiptFrame();
                    receiptFrame.src = `/pos/receipt/${window._lastPosSaleId}`;
                    document.getElementById('receiptModal').classList.add('active');
                    closePosSuccess();
                };
            } else {
                const msg = result && result.message ? result.message : 'Checkout failed. Please try again.';
                showPosMessage(msg, 'error');
            }
        } catch (err) {
            console.error('POS checkout error', err);
            // Provide clearer error message and suggest checking server logs
            showPosMessage('Checkout request failed. Please check server and try again.', 'error');
        }
    }

    function closeReceiptModal() {
        document.getElementById('receiptModal').classList.remove('active');
    }

    function printReceiptFrame() {
        const frame = document.getElementById('receiptFrame');
        if (frame) {
            frame.contentWindow.focus();
            frame.contentWindow.print();
        }
    }

    let posQrScanner = null;

    const posScanButton = document.getElementById('posOpenScanModal');
    if (posScanButton) {
        posScanButton.addEventListener('click', () => {
            if (!window.Html5QrcodeScanner) {
                const script = document.createElement('script');
                script.src = 'https://cdnjs.cloudflare.com/ajax/libs/html5-qrcode/2.3.8/html5-qrcode.min.js';
                script.onload = () => openPosScanner();
                document.head.appendChild(script);
            } else {
                openPosScanner();
            }
        });
    }

    function openPosScanner() {
        const modal = document.getElementById('posScanModal');
        if (modal) {
            modal.style.display = 'flex';
            modal.classList.add('active');
        }

        if (window.Html5QrcodeScanner) {
            try {
                const viewportMin = Math.min(window.innerWidth || 320, window.innerHeight || 480);
                const qrboxSize = Math.min(320, Math.max(160, Math.floor(viewportMin * 0.6)));

                posQrScanner = new Html5QrcodeScanner(
                    'pos-qr-scanner',
                    { fps: 15, qrbox: qrboxSize, rememberLastUsedCamera: true },
                    false
                );

                posQrScanner.render(
                    (decodedText) => {
                        const code = decodedText.trim();
                        // Find product by SKU
                        const itemEl = document.querySelector(`.product-item[data-sku="${code}"]`);
                        if (itemEl) {
                            const productId = parseInt(itemEl.dataset.id);
                            addToPosCart(productId);
                            showPosMessage(`Added ${itemEl.dataset.name} to cart.`, 'success');
                        } else {
                            alert(`Product with SKU "${code}" not found in current inventory list.`);
                        }
                        closePosScanner();
                    },
                    (error) => {
                        // ignore intermittent scan errors
                    }
                );
            } catch (e) {
                console.error('POS QR init error', e);
            }
        }
    }

    function closePosScanner() {
        const modal = document.getElementById('posScanModal');
        if (modal) {
            modal.classList.remove('active');
            modal.style.display = 'none';
        }
        if (posQrScanner) {
            try { posQrScanner.clear(); } catch(e) {}
            posQrScanner = null;
        }
    }

    // Non-blocking message area for POS actions
    function showPosMessage(message, type = 'info', timeout = 4000) {
        let container = document.getElementById('posMessageContainer');
        if (!container) {
            container = document.createElement('div');
            container.id = 'posMessageContainer';
            container.style.position = 'fixed';
            container.style.bottom = '18px';
            container.style.left = '50%';
            container.style.transform = 'translateX(-50%)';
            container.style.zIndex = '2000';
            document.body.appendChild(container);
        }

        const msg = document.createElement('div');
        msg.className = 'pcm-toast';
        // Style by type
        if (type === 'error') {
            msg.style.background = 'linear-gradient(90deg, #ef4444, #dc2626)';
        } else if (type === 'success') {
            msg.style.background = 'linear-gradient(90deg, #10b981, #059669)';
        } else {
            msg.style.background = 'rgba(15,23,42,0.9)';
        }
        msg.style.color = '#fff';
        msg.style.padding = '10px 14px';
        msg.style.borderRadius = '10px';
        msg.style.boxShadow = '0 6px 20px rgba(2,6,23,0.4)';
        msg.style.marginTop = '8px';
        msg.style.fontSize = '13px';
        msg.innerText = message;

        container.appendChild(msg);
        setTimeout(() => {
            msg.style.transition = 'opacity 300ms ease';
            msg.style.opacity = '0';
            setTimeout(() => msg.remove(), 350);
        }, timeout);
    }
</script>
@endsection
