<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Invoice - {{ $sale->invoice_number }}</title>
    <style>
        body {
            font-family: 'Inter', sans-serif;
            font-size: 13px;
            color: #202124;
            padding: 16px;
            margin: 0;
            background: #fff;
        }
        .receipt-shell {
            max-width: 640px;
            margin: 0 auto;
            border: 1px solid #e2e8f0;
            border-radius: 18px;
            padding: 24px;
            box-shadow: 0 16px 50px rgba(15, 23, 42, 0.08);
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .bold { font-weight: 700; }
        .header { margin-bottom: 22px; }
        .header h2 { margin: 0 0 8px; font-size: 24px; letter-spacing: -0.4px; }
        .receipt-tagline { color: #475569; font-size: 12px; letter-spacing: 0.3px; text-transform: uppercase; margin-bottom: 8px; }
        .header p { margin: 4px 0; font-size: 12px; color: #475569; }
        .meta { border-bottom: 1px solid #e2e8f0; padding-bottom: 12px; margin-bottom: 18px; font-size: 12px; color: #475569; }
        .meta div { margin-bottom: 6px; }
        .items-table { width: 100%; border-collapse: collapse; margin-bottom: 14px; }
        .items-table th { border-bottom: 2px solid #e2e8f0; font-size: 12px; text-align: left; padding: 10px 0 8px; color: #334155; }
        .items-table td { padding: 10px 0; font-size: 12px; color: #334155; }
        .items-table td span { display: block; color: #64748b; font-size: 11px; margin-top: 4px; }
        .totals { border-top: 2px solid #e2e8f0; padding-top: 14px; margin-top: 14px; font-size: 13px; }
        .totals-row { display: flex; justify-content: space-between; margin-bottom: 8px; }
        .totals-row.bold { font-weight: 700; color: #0f172a; }
        .receipt-note-box { margin-top: 18px; padding: 16px; border-radius: 14px; background: #f8fafc; border: 1px solid #e2e8f0; }
        .receipt-note-box strong { display: block; margin-bottom: 8px; color: #0f172a; }
        .footer { margin-top: 24px; padding-top: 16px; border-top: 1px solid #e2e8f0; font-size: 11px; color: #64748b; }
        .footer p { margin: 6px 0; }
        @media print {
            body { padding: 0; }
            .receipt-shell { box-shadow: none; border: none; }
        }
    </style>
</head>
<body>
    <div class="receipt-shell">
        <div class="header text-center">
            <div class="receipt-tagline">{{ \App\Models\SystemSetting::getValue('system_name', 'PCM Inventory') }}</div>
            <h2>Sales Receipt</h2>
            <p>Thank you for shopping with {{ \App\Models\SystemSetting::getValue('system_name', 'PCM Inventory') }}.</p>
        </div>
        <div class="meta">
            <div><strong>Invoice No:</strong> {{ $sale->invoice_number }}</div>
            <div><strong>Date:</strong> {{ \Carbon\Carbon::parse($sale->sale_date)->format('M d, Y h:i A') }}</div>
            <div><strong>Cashier:</strong> {{ $sale->cashier->name }} (@<span>{{ $sale->cashier->username }}</span>)</div>
        </div>

    <table class="items-table">
        <thead>
            <tr>
                <th>Item Description</th>
                <th class="text-center">Qty</th>
                <th class="text-right">Price</th>
                <th class="text-right">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($sale->items as $item)
                <tr>
                    <td>
                        {{ $item->product->name }}
                        @if($item->discount_applied > 0)
                            <div style="font-size: 9px; color: #555;">(Disc: -Tsh {{ number_format($item->discount_applied, 2) }} each)</div>
                        @endif
                    </td>
                    <td class="text-center">{{ $item->quantity }}</td>
                    <td class="text-right">Tsh {{ number_format($item->price - $item->discount_applied, 2) }}</td>
                    <td class="text-right">Tsh {{ number_format($item->subtotal, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="totals">
        <div class="totals-row">
            <span>Subtotal:</span>
            <span>Tsh {{ number_format($sale->total_amount - $sale->shipping_fee - $sale->tax + $sale->discount_amount, 2) }}</span>
        </div>
        @if($sale->shipping_fee > 0)
        <div class="totals-row">
            <span>Shipping:</span>
            <span>Tsh {{ number_format($sale->shipping_fee, 2) }}</span>
        </div>
        @endif
        @if($sale->tax > 0)
        <div class="totals-row">
            <span>Govt Tax:</span>
            <span>Tsh {{ number_format($sale->tax, 2) }}</span>
        </div>
        @endif
        @if($sale->discount_amount > 0)
        <div class="totals-row bold" style="color: #d00;">
            <span>Discount Applied:</span>
            <span>-Tsh {{ number_format($sale->discount_amount, 2) }}</span>
        </div>
        @endif
        <div class="totals-row bold" style="font-size: 15px; border-top: 1px solid #000; padding-top: 4px; margin-top: 4px;">
            <span>GRAND TOTAL:</span>
            <span>Tsh {{ number_format($sale->total_amount, 2) }}</span>
        </div>
    </div>

    @if(!empty($receiptNote))
    <div class="receipt-note-box">
        <strong>Manager Note</strong>
        <div>{{ $receiptNote }}</div>
    </div>
    @endif

    <div class="footer text-center">
        <p style="margin-top:8px; white-space:pre-line;">{!! nl2br(e($receiptFooter)) !!}</p>
        <p>Please keep this receipt for return/exchanges within 7 days.</p>
        <p>Powered by Venajon Digital Developers</p>
        @if(!empty($receiptFooter))
            
        @endif
    </div>
</body>
</html>
