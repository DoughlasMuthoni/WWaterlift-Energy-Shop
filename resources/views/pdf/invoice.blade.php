<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Invoice {{ $order->reference }} — Waterlift Energy</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, Helvetica, sans-serif; color: #1A1A2E; background: #fff; font-size: 14px; }

        .no-print { padding: 16px 32px; background: #f5f5f5; border-bottom: 1px solid #e5e7eb; display: flex; align-items: center; justify-content: space-between; gap: 12px; }
        .no-print a { font-size: 13px; color: #6B7280; text-decoration: none; }
        .no-print a:hover { color: #262261; }
        .btn-print { background: #262261; color: #fff; border: none; padding: 10px 24px; border-radius: 8px; font-size: 14px; font-weight: 600; cursor: pointer; }
        .btn-print:hover { background: #1a1846; }

        .page { max-width: 720px; margin: 0 auto; padding: 40px 32px; }

        .header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 36px; padding-bottom: 24px; border-bottom: 3px solid #262261; }
        .brand-name { font-size: 22px; font-weight: 800; color: #262261; letter-spacing: -0.5px; }
        .brand-sub { font-size: 12px; color: #6B7280; margin-top: 2px; }
        .invoice-label { font-size: 28px; font-weight: 800; color: #ee7f23; text-align: right; }
        .invoice-ref { font-size: 12px; color: #6B7280; text-align: right; font-family: monospace; margin-top: 4px; }

        .meta-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 24px; margin-bottom: 32px; }
        .meta-block h3 { font-size: 10px; font-weight: 700; color: #6B7280; text-transform: uppercase; letter-spacing: 0.08em; margin-bottom: 8px; }
        .meta-block p { font-size: 13px; color: #1A1A2E; line-height: 1.6; }
        .meta-block p.ref { font-family: monospace; font-size: 13px; font-weight: 700; color: #262261; }

        table { width: 100%; border-collapse: collapse; margin-bottom: 24px; }
        thead th { background: #262261; color: #fff; padding: 10px 12px; font-size: 12px; font-weight: 600; text-align: left; }
        thead th:last-child, thead th:nth-child(3), thead th:nth-child(2) { text-align: right; }
        tbody tr:nth-child(even) { background: #f9fafb; }
        tbody td { padding: 10px 12px; font-size: 13px; border-bottom: 1px solid #e5e7eb; }
        tbody td:nth-child(2), tbody td:nth-child(3), tbody td:last-child { text-align: right; }
        .sku { font-size: 11px; color: #6B7280; font-family: monospace; }

        .totals { width: 260px; margin-left: auto; }
        .totals-row { display: flex; justify-content: space-between; padding: 6px 0; font-size: 13px; color: #6B7280; border-bottom: 1px solid #e5e7eb; }
        .totals-row.total { font-size: 16px; font-weight: 800; color: #1A1A2E; border-bottom: none; padding-top: 10px; }
        .totals-row.total span:last-child { color: #ee7f23; }

        .status-badge { display: inline-block; padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 700; text-transform: capitalize;
            background: #d1fae5; color: #065f46; }

        .footer { margin-top: 48px; padding-top: 20px; border-top: 1px solid #e5e7eb; display: flex; justify-content: space-between; align-items: center; }
        .footer p { font-size: 11px; color: #9CA3AF; line-height: 1.6; }
        .accent-bar { width: 48px; height: 4px; background: #ee7f23; border-radius: 2px; margin-bottom: 8px; }

        @media print {
            .no-print { display: none !important; }
            body { font-size: 13px; }
            .page { padding: 24px; max-width: 100%; }
            .btn-print { display: none; }
        }
    </style>
</head>
<body>

<div class="no-print">
    <a href="{{ route('account.order-detail', $order) }}">← Back to Order</a>
    <button class="btn-print" onclick="window.print()">🖨 Print / Save as PDF</button>
</div>

<div class="page">

    <div class="header">
        <div>
            <div class="accent-bar"></div>
            <div class="brand-name">Waterlift Energy Limited</div>
            <div class="brand-sub">Water & Energy Solutions in Kenya</div>
        </div>
        <div>
            <div class="invoice-label">INVOICE</div>
            <div class="invoice-ref">{{ $order->reference }}</div>
        </div>
    </div>

    <div class="meta-grid">
        <div class="meta-block">
            <h3>Billed To</h3>
            <p><strong>{{ $order->customer_name }}</strong></p>
            <p>{{ $order->customer_email }}</p>
            <p>{{ $order->customer_phone }}</p>
            @if($order->shipping_address)
            @php $addr = $order->shipping_address; @endphp
            <p>{{ $addr['address'] ?? '' }}</p>
            <p>{{ $addr['county'] ?? '' }}, Kenya</p>
            @endif
        </div>
        <div class="meta-block" style="text-align:right">
            <h3>Invoice Details</h3>
            <p class="ref">{{ $order->reference }}</p>
            <p>Date: {{ $order->created_at->format('d M Y') }}</p>
            <p style="margin-top:6px">Status: <span class="status-badge">{{ $order->status }}</span></p>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Item</th>
                <th>SKU</th>
                <th>Unit Price</th>
                <th>Qty</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->items as $item)
            <tr>
                <td>{{ $item->product_name }}</td>
                <td style="text-align:right"><span class="sku">{{ $item->product_sku }}</span></td>
                <td style="text-align:right">KES {{ number_format($item->unit_price, 0) }}</td>
                <td style="text-align:right">{{ $item->quantity }}</td>
                <td style="text-align:right; font-weight:600;">KES {{ number_format($item->subtotal, 0) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="totals">
        <div class="totals-row">
            <span>Subtotal</span>
            <span>KES {{ number_format($order->subtotal, 0) }}</span>
        </div>
        @if($order->shipping_cost > 0)
        <div class="totals-row">
            <span>Shipping</span>
            <span>KES {{ number_format($order->shipping_cost, 0) }}</span>
        </div>
        @endif
        <div class="totals-row total">
            <span>Total</span>
            <span>KES {{ number_format($order->total, 0) }}</span>
        </div>
    </div>

    @if($order->installation_requested ?? false)
    <div style="margin-top:24px;padding:14px 16px;background:#eef2ff;border:1px solid #c7d2fe;border-radius:8px;font-size:13px;color:#3730a3;">
        <strong>Installation Service Requested</strong>
        @if($order->installation_notes)
        <p style="margin-top:4px;color:#4b5563;">{{ $order->installation_notes }}</p>
        @endif
    </div>
    @endif

    <div class="footer">
        <div>
            <p><strong>Waterlift Energy Limited</strong></p>
            <p>Nairobi, Kenya</p>
            <p>store.waterliftsolar.africa</p>
        </div>
        <div style="text-align:right">
            <p>Thank you for your order.</p>
            <p>For queries: stores@waterliftsolar.africa</p>
        </div>
    </div>

</div>
</body>
</html>
