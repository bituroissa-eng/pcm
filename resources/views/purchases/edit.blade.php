@extends('layouts.pcm')

@section('title', 'Edit Purchase Order')
@section('page_title', 'Edit Purchase Order')
@section('page_subtitle', 'Update purchase details and review ordered items')

@section('content')
<div class="card">
    <div class="card-title">Edit Purchase Order #{{ $purchase->id }}</div>
    <div class="card-subtitle">Modify purchase date, shipping fee, or tax for this procurement transaction.</div>

    <form action="{{ route('manager.purchase.update', $purchase->id) }}" method="POST">
        @csrf
        @method('PATCH')

        <div class="grid-2" style="gap: 20px; margin-top: 20px;">
            <div class="form-group">
                <label class="form-label">Purchase Date</label>
                <input type="date" name="purchase_date" class="form-control" value="{{ old('purchase_date', \Carbon\Carbon::parse($purchase->purchase_date)->format('Y-m-d')) }}" required>
            </div>
            <div class="form-group">
                <label class="form-label">Shipping / Freight Fee (Tsh)</label>
                <input type="number" name="shipping_fee" step="0.01" min="0" class="form-control" value="{{ old('shipping_fee', $purchase->shipping_fee) }}" required>
            </div>
            <div class="form-group">
                <label class="form-label">Government Tax (Tsh)</label>
                <input type="number" name="tax" step="0.01" min="0" class="form-control" value="{{ old('tax', $purchase->tax) }}" required>
            </div>
            <div class="form-group">
                <label class="form-label">Created By</label>
                <input type="text" class="form-control" value="{{ $purchase->creator->name ?? 'System' }}" disabled>
            </div>
        </div>

        @php
            $itemsTotal = $purchase->items->sum(function ($item) {
                return $item->quantity * $item->purchase_price;
            });
        @endphp

        <div style="margin-top: 28px;">
            <div class="card-title" style="font-size: 14px; margin-bottom: 12px;">Purchased Items</div>
            <div class="table-wrap" style="overflow-x:auto;">
                <table class="pcm-table">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Qty</th>
                            <th>Unit Cost</th>
                            <th>Expiry</th>
                            <th>Line Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($purchase->items as $item)
                        <tr>
                            <td>{{ $item->product->name ?? 'Unknown Product' }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td>Tsh {{ number_format($item->purchase_price, 2) }}</td>
                            <td>{{ $item->expiry_date ? $item->expiry_date->format('Y-m-d') : 'N/A' }}</td>
                            <td>Tsh {{ number_format($item->quantity * $item->purchase_price, 2) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="flex-between" style="margin-top: 16px; gap: 16px; flex-wrap: wrap; background: rgba(255,255,255,0.03); border: 1px solid var(--border); border-radius: var(--radius); padding: 16px;">
                <div>
                    <div class="text-muted" style="font-size: 13px; margin-bottom: 4px;">Items Total</div>
                    <div style="font-size: 18px; font-weight: 700;">Tsh {{ number_format($itemsTotal, 2) }}</div>
                </div>
                <div>
                    <div class="text-muted" style="font-size: 13px; margin-bottom: 4px;">Current Total Amount</div>
                    <div style="font-size: 18px; font-weight: 700;">Tsh {{ number_format($purchase->total_amount, 2) }}</div>
                </div>
            </div>
        </div>

        <div class="grid-2" style="margin-top: 24px; gap: 14px;">
            <a href="{{ route('purchases.index') }}" class="btn btn-secondary">Cancel</a>
            <button type="submit" class="btn btn-primary">Save Purchase Changes</button>
        </div>
    </form>
</div>
@endsection
