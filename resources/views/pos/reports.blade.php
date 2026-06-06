@extends('layouts.pcm')

@section('title', config('app.name', 'PCM Inventory System') . ' - Sales Reports')
@section('page_title', 'Sales Reports')

@section('content')
<style>
    .report-header { margin-bottom: 22px; }
    .report-header h1 { font-size: 28px; color: var(--text-primary); margin-bottom: 8px; }
    .report-header p { color: var(--text-secondary); font-size: 14px; }
    .metrics-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 24px; }
    .metric-card { background: var(--bg-secondary); border: 1px solid var(--border); border-radius: 16px; padding: 20px; box-shadow: 0 14px 38px rgba(15,23,42,.06); }
    .metric-label { font-size: 12px; color: var(--text-secondary); text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 8px; }
    .metric-value { font-size: 24px; font-weight: 700; color: var(--text-primary); }
    .metric-change { font-size: 12px; color: var(--success); margin-top: 4px; }
    .filters-section { background: var(--bg-secondary); border: 1px solid var(--border); border-radius: 16px; padding: 20px; margin-bottom: 24px; box-shadow: 0 14px 38px rgba(15,23,42,.06); }
    .filters-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 14px; align-items: flex-end; }
    .filter-group { display: flex; flex-direction: column; gap: 6px; }
    .filter-group label { font-size: 13px; color: var(--text-primary); font-weight: 600; }
    .filter-group select, .filter-group input { background: var(--bg-card); border: 1px solid var(--border); border-radius: 12px; padding: 11px 14px; color: var(--text-primary); font-size: 14px; }
    .filter-group select:focus, .filter-group input:focus { outline: none; border-color: var(--accent); background: var(--bg-secondary); }
    .filter-actions { display: flex; gap: 10px; flex-wrap: wrap; }
    .filter-actions .btn { padding: 11px 18px; font-size: 13px; }
    .sales-card { background: var(--bg-secondary); border: 1px solid var(--border); border-radius: 18px; padding: 22px; box-shadow: 0 18px 48px rgba(15,23,42,.06); }
    .sales-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 18px; }
    .sales-header-info h2 { font-size: 18px; color: var(--text-primary); margin-bottom: 4px; }
    .sales-header-info p { font-size: 13px; color: var(--text-secondary); opacity: 0.9; }
    .sales-badges { display: flex; gap: 8px; flex-wrap: wrap; }
    .sales-table { width: 100%; overflow-x: auto; }
    .sales-table table { width: 100%; border-collapse: collapse; font-size: 14px; }
    .sales-table th { background: var(--bg-card); padding: 12px; text-align: left; color: var(--text-secondary); font-weight: 700; border-bottom: 1px solid var(--border); }
    .sales-table td { padding: 14px; border-bottom: 1px solid var(--border); color: var(--text-primary); }
    .sales-table tr:hover { background: var(--bg-card); }
    .invoice-code { background: var(--bg-card); padding: 4px 8px; border-radius: 6px; font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, 'Liberation Mono', 'Courier New', monospace; font-size: 11px; color: var(--text-primary); }
    .rep-name { color: var(--text-primary); font-weight: 600; }
    .rep-username { color: var(--text-secondary); font-size: 12px; }
    .items-list { display: flex; flex-direction: column; gap: 2px; }
    .items-list-item { font-size: 13px; color: var(--text-primary); }
    .charges-breakdown { color: var(--text-secondary); font-size: 12px; line-height: 1.6; }
    .total-amount { color: var(--accent); font-weight: 700; }
    .action-btn { background: rgba(56,189,248,.12); color: var(--info); border: none; padding: 8px 14px; border-radius: 8px; cursor: pointer; font-size: 12px; }
    .action-btn:hover { background: rgba(59,130,246,.2); }
    .pagination-section { display: flex; justify-content: space-between; align-items: center; margin-top: 18px; padding-top: 18px; border-top: 1px solid var(--border); }
    .pagination-info { font-size: 12px; color: var(--text-secondary); }
    .empty-state { text-align: center; padding: 48px 20px; color: var(--text-secondary); }
    .empty-state svg { width: 48px; height: 48px; margin-bottom: 12px; opacity: .3; }


</style>

<style>
    /* SALES PAGINATION */

.sales-pagination nav{
    display:flex;
}

.sales-pagination .pagination{
    display:flex !important;
    gap:8px;
    align-items:center;
    justify-content:center;
    flex-wrap:wrap;
    list-style:none;
    margin:0;
    padding:0;
}

.sales-pagination .page-item{
    list-style:none;
}

.sales-pagination .page-link{
    display:flex !important;
    align-items:center;
    justify-content:center;
    min-width:40px;
    height:40px;
    padding:0 14px;
    border-radius:12px;
    border:1px solid var(--border);
    background:var(--bg-card);
    color:var(--text-primary);
    text-decoration:none;
    transition:.2s;
}

.sales-pagination .page-link:hover{
    background:rgba(59,130,246,.12);
    border-color:var(--accent);
}

.sales-pagination .page-item.active .page-link{
    background:var(--accent);
    border-color:var(--accent);
    color:#fff;
}

.sales-pagination .page-item.disabled .page-link{
    opacity:.45;
    cursor:not-allowed;
}

.pagination-section{
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:16px;
    flex-wrap:wrap;
    margin-top:24px;
    padding-top:18px;
    border-top:1px solid var(--border);
}

@media(max-width:768px){

    .pagination-section{
        flex-direction:column;
        text-align:center;
    }

    .sales-pagination{
        width:100%;
        display:flex;
        justify-content:center;
    }
}
</style>

<div class="report-header">
    <h1>📊 Sales Reports</h1>
    <p>Track invoices, revenue, and team performance</p>
</div>

<div class="metrics-grid">
    <div class="metric-card">
        <div class="metric-label"> Total Revenue</div>
        <div class="metric-value">Tsh {{ number_format($totalSalesAmount, 0) }}</div>
        <div class="metric-change">{{ $invoiceCount }} invoices</div>
    </div>
    <div class="metric-card">
        <div class="metric-label"> Units Sold</div>
        <div class="metric-value">{{ number_format($totalUnitsSold) }}</div>
        <div class="metric-change">across all sales</div>
    </div>
    <div class="metric-card">
        <div class="metric-label">📈 Average Invoice</div>
        <div class="metric-value">Tsh {{ number_format($averageInvoice, 0) }}</div>
        <div class="metric-change">per invoice</div>
    </div>
    <div class="metric-card">
        <div class="metric-label">👥 Active Reps</div>
        <div class="metric-value">{{ $cashiers->count() }}</div>
        <div class="metric-change">cashiers & sales team</div>
    </div>
    <div class="metric-card">
        <div class="metric-label">📅 Period</div>
        <div class="metric-value" style="font-size: 16px;">
            {{ request('start_date') ? \Carbon\Carbon::parse(request('start_date'))->format('M d, Y') : 'All dates' }}
        </div>
        <div class="metric-change">
            to {{ request('end_date') ? \Carbon\Carbon::parse(request('end_date'))->format('M d, Y') : 'Now' }}
        </div>
    </div>
</div>

<div class="filters-section">
    <form action="{{ route('pos.reports') }}" method="GET" class="filters-grid" style="display:flex; flex-direction:column; gap:16px;">
        <div class="filters-grid" style="width:100%; display:grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 14px; align-items: flex-end;">
            <div class="filter-group">
                <label>Sales Rep</label>
                <select name="cashier_id">
                    <option value="">All Representatives</option>
                    @foreach($cashiers as $c)
                        <option value="{{ $c->id }}" {{ request('cashier_id') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="filter-group">
                <label>Start Date</label>
                <input type="date" name="start_date" value="{{ request('start_date') }}">
            </div>
            <div class="filter-group">
                <label>End Date</label>
                <input type="date" name="end_date" value="{{ request('end_date') }}">
            </div>
        </div>

        <div id="extra-filters" style="display: none; border-top: 1px solid var(--border); padding-top: 16px; width:100%;">
            <div class="filters-grid" style="display:grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 14px; align-items: flex-end;">
                <div class="filter-group">
                    <label>Filter by Product</label>
                    <select name="product_id">
                        <option value="">All Products</option>
                        @foreach($products as $p)
                            <option value="{{ $p->id }}" {{ request('product_id') == $p->id ? 'selected' : '' }}>{{ $p->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="filter-group">
                    <label>Invoice Number</label>
                    <input type="text" name="invoice_number" placeholder="INV-..." value="{{ request('invoice_number') }}">
                </div>
            </div>
        </div>

        <div class="filter-actions" style="display: flex; justify-content: space-between; align-items: center; width: 100%; flex-wrap: wrap; gap: 12px;">
            <button type="button" class="btn btn-secondary" onclick="toggleExtraFilters()" id="toggle-filters-btn">Show More Filters</button>
            <div style="display: flex; gap: 10px;">
                <button type="submit" class="btn btn-primary">🔍 Filter</button>
                <a href="{{ route('pos.reports') }}" class="btn btn-secondary">↻ Reset</a>
            </div>
        </div>
    </form>
</div>

<div class="sales-card">
    <div class="sales-header">
        <div class="sales-header-info">
            <h2>Sales Transactions</h2>
            <p>{{ $sales->total() }} invoices found</p>
        </div>
        <div class="sales-badges">
            <span class="badge badge-secondary">Page {{ $sales->currentPage() }} / {{ $sales->lastPage() }}</span>
            <span class="badge badge-info">{{ $cashiers->count() }} Reps</span>
        </div>
    </div>

    <div class="sales-table">
        @if($sales->isEmpty())
            <div class="empty-state">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                <p>No sales records match your filters</p>
            </div>
        @else
            <table>
                <thead>
                    <tr>
                        <th>Invoice</th>
                        <th>Date & Time</th>
                        <th>Sold By</th>
                        <th>Items</th>
                        <th>Subtotal</th>
                        <th>Charges</th>
                        <th>Total</th>
                        <th>Receipt</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($sales as $sale)
                        <tr>
                            <td><span class="invoice-code">#{{ $sale->invoice_number }}</span></td>
                            <td>
                                {{ \Carbon\Carbon::parse($sale->sale_date)->format('M d, Y') }}
                                <div class="rep-username" style="margin-top:4px; font-size:12px; color:#94a3b8;">{{ \Carbon\Carbon::parse($sale->sale_date)->format('g:i A') }}</div>
                            </td>
                            <td>
                                <div class="rep-name">{{ $sale->cashier->name }}</div>
                                <div class="rep-username">{{ $sale->cashier->role }}</div>
                            </td>
                            <td>
                                <div class="items-list">
                                    @forelse($sale->items as $item)
                                        <div class="items-list-item">{{ Str::limit($item->product->name, 20) }} <strong>({{ $item->quantity }})</strong></div>
                                    @empty
                                        <div class="items-list-item" style="color: #94a3b8;">—</div>
                                    @endforelse
                                </div>
                            </td>
                            <td>Tsh {{ number_format($sale->total_amount - $sale->shipping_fee - $sale->tax + $sale->discount_amount, 0) }}</td>
                            <td>
                                <div class="charges-breakdown">
                                    @if($sale->shipping_fee > 0)
                                        <div>+Tsh {{ number_format($sale->shipping_fee, 0) }}</div>
                                    @endif
                                    @if($sale->tax > 0)
                                        <div>+Tsh {{ number_format($sale->tax, 0) }}</div>
                                    @endif
                                    @if($sale->discount_amount > 0)
                                        <div style="color: #86efac;">-Tsh {{ number_format($sale->discount_amount, 0) }}</div>
                                    @endif
                                </div>
                            </td>
                            <td><span class="total-amount">Tsh {{ number_format($sale->total_amount, 0) }}</span></td>
                            <td><button class="action-btn" onclick="window.open('/pos/receipt/{{ $sale->id }}', '_blank')">Preview</button></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>

   @if($sales->hasPages())
<div class="pagination-section">

    <div class="pagination-info">
        Showing
        <strong>{{ $sales->firstItem() }}</strong>
        to
        <strong>{{ $sales->lastItem() }}</strong>
        of
        <strong>{{ $sales->total() }}</strong>
        invoices
    </div>

    <div class="sales-pagination">
        {{
            $sales
                ->appends(request()->query())
                ->onEachSide(1)
                ->links('pagination::bootstrap-4')
        }}
    </div>

</div>
@endif
</div>
@endsection

@section('scripts')
<script>
function toggleExtraFilters() {
    const el = document.getElementById('extra-filters');
    const btn = document.getElementById('toggle-filters-btn');
    if (el.style.display === 'none') {
        el.style.display = 'block';
        btn.innerText = 'Hide Filters';
    } else {
        el.style.display = 'none';
        btn.innerText = 'Show More Filters';
    }
}

document.addEventListener('DOMContentLoaded', () => {
    const urlParams = new URLSearchParams(window.location.search);
    if ((urlParams.has('product_id') && urlParams.get('product_id') !== '') || 
        (urlParams.has('invoice_number') && urlParams.get('invoice_number') !== '')) {
        toggleExtraFilters();
    }
});

const perPageSelect = document.getElementById('perPageSelect');

if(perPageSelect){
    perPageSelect.addEventListener('change', function(){

        const url = new URL(window.location.href);

        url.searchParams.set('per_page', this.value);
        url.searchParams.set('page', 1);

        window.location.href = url.toString();
    });
}
</script>
@endsection
