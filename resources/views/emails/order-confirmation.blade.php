<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Order Confirmed — {{ $order->reference }}</title>
</head>
<body style="margin:0;padding:0;background:#f5f5f5;font-family:Inter,Arial,sans-serif;color:#1A1A2E;">

<table width="100%" cellpadding="0" cellspacing="0" style="background:#f5f5f5;padding:32px 16px;">
    <tr>
        <td align="center">
            <table width="100%" cellpadding="0" cellspacing="0" style="max-width:560px;">

                {{-- Header --}}
                <tr>
                    <td style="background:#262261;border-radius:12px 12px 0 0;padding:28px 32px;text-align:center;">
                        <p style="margin:0;color:#ffffff;font-size:22px;font-weight:700;letter-spacing:-0.3px;">Waterlift Energy</p>
                        <p style="margin:4px 0 0;color:rgba(255,255,255,0.65);font-size:13px;">Water & Energy Solutions</p>
                    </td>
                </tr>

                {{-- Body --}}
                <tr>
                    <td style="background:#ffffff;padding:32px;">

                        <h1 style="margin:0 0 4px;font-size:22px;color:#262261;">Order Confirmed!</h1>
                        <p style="margin:0 0 24px;color:#6B7280;font-size:15px;">Thank you, {{ $order->customer_name }}. Your order has been received and payment confirmed.</p>

                        {{-- Order meta --}}
                        <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:24px;border:1px solid #E5E7EB;border-radius:8px;overflow:hidden;">
                            <tr style="background:#F9FAFB;">
                                <td style="padding:10px 16px;font-size:13px;color:#6B7280;border-bottom:1px solid #E5E7EB;">Order Reference</td>
                                <td style="padding:10px 16px;font-size:13px;font-weight:700;color:#262261;font-family:monospace;text-align:right;border-bottom:1px solid #E5E7EB;">{{ $order->reference }}</td>
                            </tr>
                            <tr>
                                <td style="padding:10px 16px;font-size:13px;color:#6B7280;border-bottom:1px solid #E5E7EB;">Date</td>
                                <td style="padding:10px 16px;font-size:13px;color:#1A1A2E;text-align:right;border-bottom:1px solid #E5E7EB;">{{ $order->created_at->format('d M Y, H:i') }}</td>
                            </tr>
                            <tr style="background:#F9FAFB;">
                                <td style="padding:10px 16px;font-size:13px;font-weight:700;color:#1A1A2E;">Total Paid</td>
                                <td style="padding:10px 16px;font-size:15px;font-weight:700;color:#ee7f23;text-align:right;">KES {{ number_format($order->total, 0) }}</td>
                            </tr>
                        </table>

                        {{-- Items --}}
                        <h2 style="margin:0 0 12px;font-size:15px;font-weight:700;color:#1A1A2E;">Items Ordered</h2>
                        <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:24px;">
                            @foreach($order->items as $item)
                            <tr>
                                <td style="padding:10px 0;border-bottom:1px solid #E5E7EB;font-size:14px;color:#1A1A2E;">
                                    {{ $item->product_name }}
                                    <span style="color:#6B7280;"> × {{ $item->quantity }}</span>
                                </td>
                                <td style="padding:10px 0;border-bottom:1px solid #E5E7EB;font-size:14px;font-weight:600;color:#1A1A2E;text-align:right;white-space:nowrap;">
                                    KES {{ number_format($item->subtotal, 0) }}
                                </td>
                            </tr>
                            @endforeach
                        </table>

                        {{-- Installation notice --}}
                        @if($order->installation_requested)
                        <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:16px;">
                            <tr>
                                <td style="background:#FFF7ED;border:1px solid #FED7AA;border-radius:8px;padding:16px;">
                                    <p style="margin:0 0 4px;font-size:13px;font-weight:700;color:#C2410C;">Installation Service Requested</p>
                                    <p style="margin:0;font-size:13px;color:#4B5563;line-height:1.6;">Our team will contact you to arrange and quote for installation. {{ $order->installation_notes ? 'Your notes: ' . $order->installation_notes : '' }}</p>
                                </td>
                            </tr>
                        </table>
                        @endif

                        {{-- Shipping notice --}}
                        <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:24px;">
                            <tr>
                                <td style="background:#EEF2FF;border:1px solid #C7D2FE;border-radius:8px;padding:16px;">
                                    <p style="margin:0 0 4px;font-size:13px;font-weight:700;color:#262261;">Shipping Information</p>
                                    <p style="margin:0;font-size:13px;color:#4B5563;line-height:1.6;">Shipping costs are not calculated online. After you complete your payment, we will contact you within 24 hours to discuss shipping options and provide a shipping quote.</p>
                                </td>
                            </tr>
                        </table>

                        {{-- Account CTA --}}
                        @if($isNewAccount && $passwordResetToken)
                        <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:24px;">
                            <tr>
                                <td style="background:#F0FDF4;border:1px solid #BBF7D0;border-radius:8px;padding:16px;">
                                    <p style="margin:0 0 4px;font-size:13px;font-weight:700;color:#15803D;">Your account has been created</p>
                                    <p style="margin:0 0 12px;font-size:13px;color:#4B5563;line-height:1.6;">
                                        We created an account for <strong>{{ $order->customer_email }}</strong> so you can track this and future orders. Set your password to get started.
                                    </p>
                                    <a href="{{ url(route('password.reset', ['token' => $passwordResetToken, 'email' => $order->customer_email])) }}"
                                       style="display:inline-block;background:#16A34A;color:#ffffff;font-size:13px;font-weight:600;padding:10px 22px;border-radius:7px;text-decoration:none;">
                                        Set Your Password →
                                    </a>
                                </td>
                            </tr>
                        </table>
                        @else
                        <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:24px;">
                            <tr>
                                <td align="center">
                                    <a href="{{ config('app.url') }}/account/orders"
                                       style="display:inline-block;background:#262261;color:#ffffff;font-size:14px;font-weight:600;padding:12px 28px;border-radius:8px;text-decoration:none;">
                                        View Your Order
                                    </a>
                                </td>
                            </tr>
                        </table>
                        @endif

                        <p style="font-size:13px;color:#6B7280;line-height:1.6;margin:0 0 8px;">Questions? Reply to this email or contact us at
                            <a href="mailto:stores@waterliftsolar.africa" style="color:#ee7f23;text-decoration:none;">stores@waterliftsolar.africa</a>
                        </p>

                    </td>
                </tr>

                {{-- Footer --}}
                <tr>
                    <td style="background:#F9FAFB;border-top:1px solid #E5E7EB;border-radius:0 0 12px 12px;padding:16px 32px;text-align:center;">
                        <p style="margin:0;font-size:12px;color:#9CA3AF;">Waterlift Energy Limited — Nairobi, Kenya</p>
                        <p style="margin:4px 0 0;font-size:12px;color:#9CA3AF;">
                            <a href="{{ config('app.url') }}" style="color:#9CA3AF;">store.waterliftsolar.africa</a>
                        </p>
                    </td>
                </tr>

            </table>
        </td>
    </tr>
</table>

</body>
</html>
