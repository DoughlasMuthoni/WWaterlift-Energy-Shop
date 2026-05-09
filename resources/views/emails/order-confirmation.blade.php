<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>Order Confirmed</title></head>
<body style="font-family:Inter,sans-serif;color:#1A1A2E;background:#f5f5f5;padding:24px;">
    <div style="max-width:560px;margin:0 auto;background:#fff;border-radius:12px;padding:32px;">
        <h1 style="color:#262261;font-size:24px;margin-bottom:4px;">Order Confirmed!</h1>
        <p style="color:#6B7280;margin-top:0;">Thank you, {{ $order->customer_name }}.</p>

        <table style="width:100%;border-collapse:collapse;margin:24px 0;">
            <tr><td style="padding:8px 0;color:#6B7280;font-size:14px;">Reference</td><td style="text-align:right;font-weight:700;color:#262261;font-family:monospace;">{{ $order->reference }}</td></tr>
            <tr><td style="padding:8px 0;color:#6B7280;font-size:14px;border-top:1px solid #E5E7EB;">Total</td><td style="text-align:right;font-weight:700;border-top:1px solid #E5E7EB;">KES {{ number_format($order->total, 0) }}</td></tr>
        </table>

        <h2 style="font-size:16px;color:#1A1A2E;margin-bottom:12px;">Items Ordered</h2>
        @foreach($order->items as $item)
        <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid #E5E7EB;font-size:14px;">
            <span>{{ $item->product_name }} × {{ $item->quantity }}</span>
            <span style="font-weight:600;">KES {{ number_format($item->subtotal, 0) }}</span>
        </div>
        @endforeach

        <p style="font-size:14px;color:#6B7280;margin-top:24px;">Our team will contact you to arrange delivery. Typical lead time is 3–7 business days.</p>

        <p style="font-size:14px;color:#6B7280;">Questions? Email us at <a href="mailto:info@waterliftenergy.co.ke" style="color:#ee7f23;">info@waterliftenergy.co.ke</a></p>
        <p style="font-size:12px;color:#9CA3AF;margin-top:32px;">Waterlift Energy Limited — Nairobi, Kenya</p>
    </div>
</body>
</html>
