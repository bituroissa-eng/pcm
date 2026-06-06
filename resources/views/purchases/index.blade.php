@extends('layouts.pcm')

@section('title', 'Purchasing & Procurement')
@section('page_title', 'Purchasing & Procurement')
@section('page_subtitle', 'Replenish inventory stock, log purchase orders, and set expiry dates')

@section('content')
@php
    $canViewPurchases = auth()->user()->hasPagePermission('purchases.index', 'view');
    $canEditPurchases = auth()->user()->hasPagePermission('purchases.index', 'edit');
    $canDeletePurchases = auth()->user()->hasPagePermission('purchases.index', 'delete');
@endphp
<div class="grid-2">
    {{-- NEW PURCHASE ORDER CARD --}}
    <div class="card">
        <div class="card-title">New Purchase Order</div>
        <div class="card-subtitle">Select products, define purchase costs, and replenish stock levels</div>

        @unless($canEditPurchases)
            <div style="background: rgba(254,226,226,0.35); border: 1px solid rgba(239,68,68,0.3); border-radius: 8px; padding: 14px; margin-bottom: 16px; color: var(--danger);">
                <strong>Purchase editing is restricted.</strong> Your current category can view purchase data but cannot add, edit, or delete purchase orders.
            </div>
        @endunless

        {{-- Add item form controls --}}
        <div style="background: rgba(255,255,255,0.02); border: 1px solid var(--border); border-radius: var(--radius); padding: 16px; margin-bottom: 20px;">
            <h4 style="font-size: 14px; font-weight: 600; color: var(--text-primary); margin-bottom: 12px; display: flex; align-items: center; gap: 8px;">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                Add Product to Order Cart
            </h4>
            <div class="form-group">
                <label class="form-label">Search Product by Name or SKU</label>
                <select id="productSelect" class="form-control">
                    <option value="">-- Select a product --</option>
                    @foreach($products as $prod)
                        <option value="{{ $prod->id }}" data-name="{{ $prod->name }}" data-sku="{{ $prod->sku }}" data-cost="{{ $prod->purchase_price }}">
                            {{ $prod->name }} (SKU: {{ $prod->sku }}, Qty: {{ $prod->quantity }} units)
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="grid-3" style="margin-top: 12px;">
                <div class="form-group" style="margin-bottom: 0;">
                    <label class="form-label">Quantity</label>
                    <input type="number" id="itemQty" value="1" min="1" class="form-control">
                </div>
                <div class="form-group" style="margin-bottom: 0;">
                    <label class="form-label">Cost Price (Tsh)</label>
                    <input type="number" step="0.01" id="itemCost" value="0.00" min="0" class="form-control">
                </div>
                <div class="form-group" style="margin-bottom: 0;">
                    <label class="form-label">Expiry Date</label>
                    <input type="date" id="itemExpiry" class="form-control">
                </div>
            </div>
            <button type="button" id="addToCartBtn" class="btn btn-success" style="width: 100%; margin-top: 14px; justify-content: center;" {{ $canEditPurchases ? '' : 'disabled' }}>
                Add to Cart
            </button>
        </div>

        {{-- Cart Table --}}
        <form action="{{ route('manager.purchase.store') }}" method="POST" id="purchaseForm">
            @csrf
            <input type="hidden" name="cart_items" id="cartItemsJson" value="[]">

            <div style="margin-bottom: 20px;">
                <h4 style="font-size: 13px; font-weight: 600; color: var(--text-secondary); text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 8px;">
                    Order Cart Items
                </h4>
                <div class="table-wrap" style="max-height: 250px; overflow-y: auto; border: 1px solid var(--border); border-radius: 8px;">
                    <table class="pcm-table">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Qty</th>
                                <th>Cost</th>
                                <th>Expiry</th>
                                <th>Total</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody id="cartTableBody">
                            <tr>
                                <td colspan="6" style="text-align: center; color: var(--text-muted); padding: 20px;">
                                    Cart is empty. Select products above to build purchase order.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Calculations & Extras --}}
            <div class="grid-2" style="background: rgba(255,255,255,0.01); border: 1px solid var(--border-light); border-radius: var(--radius); padding: 16px; margin-bottom: 20px;">
                <div class="form-group">
                    <label class="form-label">Purchase Date</label>
                    <input type="date" name="purchase_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Shipping / Freight Fee (Tsh)</label>
                    <input type="number" step="0.01" name="shipping_fee" id="shippingFee" value="0.00" class="form-control" required>
                </div>
                <div class="form-group" style="margin-bottom: 0;">
                    <label class="form-label">Government Tax (Tsh)</label>
                    <input type="number" step="0.01" name="tax" id="taxVal" value="0.00" class="form-control" required>
                </div>
                <div style="display: flex; flex-direction: column; justify-content: flex-end; align-items: flex-end; padding-top: 10px;">
                    <div style="font-size: 11px; color: var(--text-muted); text-transform: uppercase;">Grand Total</div>
                    <div style="font-size: 26px; font-weight: 800; color: var(--success);" id="grandTotalText">Tsh 0.00</div>
                </div>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center; height: 44px; font-size: 14px;" {{ $canEditPurchases ? '' : 'disabled' }}>
                Complete Purchase & Replenish Stock
            </button>
        </form>
    </div>

    {{-- RECENT PURCHASES HISTORY --}}
    <div class="card">
        <div class="card-title">Recent Purchase Orders</div>
        <div class="card-subtitle">List of past procurement transactions and restocked items</div>

        <div style="display: flex; flex-direction: column; gap: 14px; max-height: 600px; overflow-y: auto; padding-right: 4px;">
            @forelse($purchases as $p)
            <div style="background: rgba(255,255,255,0.03); border: 1px solid var(--border); border-radius: var(--radius); padding: 16px;">
                <div class="flex-between" style="border-bottom: 1px solid var(--border-light); padding-bottom: 8px; margin-bottom: 10px;">
                    <div>
                        <strong style="color: var(--text-primary); font-size: 14px;">Order #{{ $p->id }}</strong>
                        <span style="font-size: 11px; color: var(--text-muted); margin-left: 8px;">
                            by {{ $p->creator->name ?? 'System' }} on {{ \Carbon\Carbon::parse($p->purchase_date)->format('M j, Y') }}
                        </span>
                    </div>
                    <strong style="color: var(--success); font-size: 15px;">Tsh {{ number_format($p->total_amount, 2) }}</strong>
                </div>
                
                {{-- Purchase details --}}
                <div style="font-size: 12px; color: var(--text-secondary); margin-bottom: 8px; display: flex; gap: 14px;">
                    <div>Tax: Tsh {{ number_format($p->tax, 2) }}</div>
                    <div>Shipping: Tsh {{ number_format($p->shipping_fee, 2) }}</div>
                    <div>Items: {{ $p->items->count() }}</div>
                </div>

                <div style="display:flex; gap:10px; margin-bottom: 10px;">
                    @if($canEditPurchases)
                        <a href="{{ route('manager.purchase.edit', $p->id) }}" class="btn btn-secondary btn-sm">Edit</a>
                    @endif
                    @if($canDeletePurchases)
                        <form action="{{ route('manager.purchase.destroy', $p->id) }}" method="POST" onsubmit="return confirm('Delete this purchase order?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                        </form>
                    @endif
                </div>

                {{-- Purchased items list --}}
                <div style="background: rgba(0,0,0,0.15); border-radius: 8px; padding: 10px;">
                    <ul style="list-style: none; display: flex; flex-direction: column; gap: 6px; font-size: 12px;">
                        @foreach($p->items as $item)
                        <li style="display: flex; justify-content: space-between; align-items: center; color: var(--text-primary);">
                            <span>
                                🎁 {{ $item->product->name ?? 'Deleted Product' }} 
                                <strong style="color: var(--accent);">x{{ $item->quantity }}</strong>
                            </span>
                            <span style="color: var(--text-muted);">
                                @if($item->expiry_date)
                                    Exp: {{ $item->expiry_date->format('Y-m-d') }} · 
                                @endif
                                Tsh {{ number_format($item->purchase_price, 2) }}
                            </span>
                        </li>
                        @endforeach
                    </ul>
                </div>
            </div>
            @empty
            <div style="text-align: center; color: var(--text-muted); padding: 40px 20px;">
                No purchase transactions logged in history yet.
            </div>
            @endforelse
        </div>
    </div>
</div>

<div class="card" style="margin-top: 24px;">
    <div class="card-title">Purchased Item Summary</div>
    <div class="card-subtitle">See each product's total purchased quantity and how many units have already been sold.</div>
    <div class="table-wrap" style="overflow-x:auto; margin-top: 16px;">
        <table class="pcm-table">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>SKU</th>
                    <th>Category</th>
                    <th>Purchased</th>
                    <th>Sold</th>
                    <th>Remaining</th>
                    <th>Last Purchase Cost</th>
                </tr>
            </thead>
            <tbody>
                @forelse($purchaseItemSummaries as $summary)
                    <tr>
                        <td><strong>{{ $summary->product->name ?? 'Unknown Product' }}</strong></td>
                        <td>{{ $summary->product->sku ?? '—' }}</td>
                        <td>{{ $summary->product->category->name ?? 'Unassigned' }}</td>
                        <td>{{ number_format($summary->total_purchased) }}</td>
                        <td>{{ number_format($soldQuantities[$summary->product_id] ?? 0) }}</td>
                        <td>{{ number_format(max(0, ($summary->product->quantity ?? 0))) }}</td>
                        <td>Tsh {{ number_format($summary->average_cost, 2) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align:center;color:var(--text-muted);padding:20px;">No purchase item history available.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection

@section('scripts')
<script>
    let cart = [];

    const productSelect = document.getElementById('productSelect');
    const itemQty = document.getElementById('itemQty');
    const itemCost = document.getElementById('itemCost');
    const itemExpiry = document.getElementById('itemExpiry');
    const addToCartBtn = document.getElementById('addToCartBtn');
    const cartTableBody = document.getElementById('cartTableBody');
    const cartItemsJson = document.getElementById('cartItemsJson');
    
    const shippingFeeInput = document.getElementById('shippingFee');
    const taxInput = document.getElementById('taxVal');
    const grandTotalText = document.getElementById('grandTotalText');
    const purchaseForm = document.getElementById('purchaseForm');

    // Update cost input automatically when product selected
    productSelect.addEventListener('change', () => {
        const option = productSelect.options[productSelect.selectedIndex];
        if (option && option.value) {
            const cost = option.getAttribute('data-cost') || '0.00';
            itemCost.value = parseFloat(cost).toFixed(2);
        } else {
            itemCost.value = '0.00';
        }
    });

    // Add Item to Cart
    addToCartBtn.addEventListener('click', () => {
        const productId = productSelect.value;
        if (!productId) {
            alert('Please select a product first.');
            return;
        }

        const option = productSelect.options[productSelect.selectedIndex];
        const name = option.getAttribute('data-name');
        const sku = option.getAttribute('data-sku');
        const qty = parseInt(itemQty.value) || 0;
        const cost = parseFloat(itemCost.value) || 0;
        const expiry = itemExpiry.value || '';

        if (qty <= 0) {
            alert('Quantity must be greater than 0.');
            return;
        }

        // Check if item already exists in cart with same expiry
        const existingIndex = cart.findIndex(item => item.id === productId && item.expiry === expiry);
        if (existingIndex > -1) {
            cart[existingIndex].qty += qty;
            cart[existingIndex].cost = cost; // Update cost with latest input
        } else {
            cart.push({
                id: productId,
                name: name,
                sku: sku,
                qty: qty,
                cost: cost,
                expiry: expiry
            });
        }

        renderCart();
        
        // Reset selectors
        productSelect.value = '';
        itemQty.value = '1';
        itemCost.value = '0.00';
        itemExpiry.value = '';
    });

    // Remove from cart
    function removeFromCart(index) {
        cart.splice(index, 1);
        renderCart();
    }

    // Render Cart Table
    function renderCart() {
        if (cart.length === 0) {
            cartTableBody.innerHTML = `
                <tr>
                    <td colspan="6" style="text-align: center; color: var(--text-muted); padding: 20px;">
                        Cart is empty. Select products above to build purchase order.
                    </td>
                </tr>
            `;
            cartItemsJson.value = '[]';
            calculateTotal();
            return;
        }

        cartTableBody.innerHTML = cart.map((item, index) => `
            <tr>
                <td>
                    <strong>${item.name}</strong><br>
                    <code style="font-size: 10px; color: var(--text-muted);">${item.sku}</code>
                </td>
                <td><strong>${item.qty}</strong></td>
                <td>Tsh ${item.cost.toFixed(2)}</td>
                <td>${item.expiry ? `<span class="badge badge-warning">${item.expiry}</span>` : '<span style="color: var(--text-muted);">—</span>'}</td>
                <td><strong>Tsh ${(item.qty * item.cost).toFixed(2)}</strong></td>
                <td style="text-align: right;">
                    <button type="button" onclick="removeFromCart(${index})" class="btn btn-xs btn-danger" style="padding: 2px 6px;">✕</button>
                </td>
            </tr>
        `).join('');

        // Store json
        cartItemsJson.value = JSON.stringify(cart);
        calculateTotal();
    }

    // Calculate Grand Total
    function calculateTotal() {
        let itemsTotal = cart.reduce((sum, item) => sum + (item.qty * item.cost), 0);
        let shipping = parseFloat(shippingFeeInput.value) || 0;
        let tax = parseFloat(taxInput.value) || 0;
        let grandTotal = itemsTotal + shipping + tax;
        
        grandTotalText.innerText = `Tsh ${grandTotal.toFixed(2)}`;
    }

    shippingFeeInput.addEventListener('input', calculateTotal);
    taxInput.addEventListener('input', calculateTotal);

    // Form validation on submit
    purchaseForm.addEventListener('submit', (e) => {
        if (cart.length === 0) {
            e.preventDefault();
            alert('Please add at least one item to the cart before completing the purchase.');
        }
    });
</script>
@endsection
