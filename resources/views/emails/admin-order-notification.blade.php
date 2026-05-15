<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>New Order — {{ $order->reference }}</title></head>
<body style="margin:0;padding:0;background:#f5f5f5;font-family:Inter,Arial,sans-serif;color:#1A1A2E;">

<table width="100%" cellpadding="0" cellspacing="0" style="background:#f5f5f5;padding:32px 16px;">
    <tr>
        <td align="center">
            <table width="100%" cellpadding="0" cellspacing="0" style="max-width:560px;">

                <tr>
                    <td style="background:#ee7f23;border-radius:12px 12px 0 0;padding:20px 32px;">
                        <p style="margin:0;color:#ffffff;font-size:18px;font-weight:700;">New Order Received</p>
                        <p style="margin:4px 0 0;color:rgba(255,255,255,0.8);font-size:13px;font-family:monospace;">{{ $order->reference }}</p>
                    </td>
                </tr>

                <tr>
                    <td style="background:#ffffff;padding:32px;">

                        <h2 style="margin:0 0 16px;font-size:16px;color:#1A1A2E;">Customer</h2>
                        <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:24px;border:1px solid #E5E7EB;border-radius:8px;overflow:hidden;">
                            <tr style="background:#F9FAFB;">
                                <td style="padding:9px 16px;font-size:13px;color:#6B7280;border-bottom:1px solid #E5E7EB;width:120px;">Name</td>
                                <td style="padding:9px 16px;font-size:13px;color:#1A1A2E;border-bottom:1px solid #E5E7EB;">{{ $order->customer_name }}</td>
                            </tr>
                            <tr>
                                <td style="padding:9px 16px;font-size:13px;color:#6B7280;border-bottom:1px solid #E5E7EB;">Email</td>
                                <td style="padding:9px 16px;font-size:13px;border-bottom:1px solid #E5E7EB;">
                                    <a href="mailto:{{ $order->customer_email }}" style="color:#262261;">{{ $order->customer_email }}</a>
                                </td>
                            </tr>
                            <tr style="background:#F9FAFB;">
                                <td style="padding:9px 16px;font-size:13px;color:#6B7280;border-bottom:1px solid #E5E7EB;">Phone</td>
                                <td style="padding:9px 16px;font-size:13px;color:#1A1A2E;border-bottom:1px solid #E5E7EB;">{{ $order->customer_phone }}</td>
                            </tr>
                            <tr>
                                <td style="padding:9px 16px;font-size:13px;color:#6B7280;">Address</td>
                                <td style="padding:9px 16px;font-size:13px;color:#1A1A2E;">
                                    @php $addr = is_array($order->shipping_address) ? $order->shipping_address : json_decode($order->shipping_address, true); @endphp
                                    {{ $addr['address'] ?? '' }}@if(!empty($addr['county'])), {{ $addr['county'] }}@endif
                                </td>
                            </tr>
                        </table>

                        <h2 style="margin:0 0 12px;font-size:16px;color:#1A1A2E;">Items</h2>
                        <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:24px;">
                            @foreach($order->items as $item)
                            <tr>
                                <td style="padding:9px 0;border-bottom:1px solid #E5E7EB;font-size:14px;color:#1A1A2E;">
                                    {{ $item->product_name }} <span style="color:#6B7280;">× {{ $item->quantity }}</span>
                                </td>
                                <td style="padding:9px 0;border-bottom:1px solid #E5E7EB;font-size:14px;font-weight:600;text-align:right;white-space:nowrap;">
                                    KES {{ number_format($item->subtotal, 0) }}
                                </td>
                            </tr>
                            @endforeach
                            <tr>
                                <td style="padding:12px 0 0;font-size:15px;font-weight:700;color:#1A1A2E;">Total</td>
                                <td style="padding:12px 0 0;font-size:15px;font-weight:700;color:#ee7f23;text-align:right;">KES {{ number_format($order->total, 0) }}</td>
                            </tr>
                        </table>

                        <table width="100%" cellpadding="0" cellspacing="0">
                            <tr>
                                <td align="center">
                                    <a href="{{ config('app.url') }}/admin/orders/{{ $order->id }}"
                                       style="display:inline-block;background:#262261;color:#ffffff;font-size:14px;font-weight:600;padding:12px 28px;border-radius:8px;text-decoration:none;">
                                        View Order in Admin
                                    </a>
                                </td>
                            </tr>
                        </table>

                    </td>
                </tr>

                <tr>
                    <td style="background:#F9FAFB;border-top:1px solid #E5E7EB;border-radius:0 0 12px 12px;padding:14px 32px;text-align:center;">
                        <p style="margin:0;font-size:12px;color:#9CA3AF;">Waterlift Energy — Admin Notification</p>
                    </td>
                </tr>

            </table>
        </td>
    </tr>
</table>

</body>
</html>
