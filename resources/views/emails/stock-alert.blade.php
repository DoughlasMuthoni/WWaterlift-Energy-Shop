<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $product->name }} is back in stock</title>
</head>
<body style="margin:0;padding:0;background:#f5f5f5;font-family:Inter,Arial,sans-serif;color:#1A1A2E;">

<table width="100%" cellpadding="0" cellspacing="0" style="background:#f5f5f5;padding:32px 16px;">
    <tr>
        <td align="center">
            <table width="100%" cellpadding="0" cellspacing="0" style="max-width:560px;">

                <tr>
                    <td style="background:#262261;border-radius:12px 12px 0 0;padding:28px 32px;text-align:center;">
                        <p style="margin:0;color:#ffffff;font-size:22px;font-weight:700;">Waterlift Energy</p>
                        <p style="margin:4px 0 0;color:rgba(255,255,255,0.65);font-size:13px;">Water & Energy Solutions</p>
                    </td>
                </tr>

                <tr>
                    <td style="background:#ffffff;padding:32px;">

                        <h1 style="margin:0 0 8px;font-size:20px;color:#262261;">Good news{{ $alert->name ? ', ' . $alert->name : '' }}!</h1>
                        <p style="margin:0 0 24px;color:#6B7280;font-size:15px;">
                            <strong style="color:#1A1A2E;">{{ $product->name }}</strong> is now back in stock and ready to order.
                        </p>

                        @if($product->primary_image_path)
                        <div style="text-align:center;margin-bottom:24px;">
                            <img src="{{ url(\Illuminate\Support\Facades\Storage::url($product->primary_image_path)) }}"
                                 alt="{{ $product->name }}"
                                 style="max-width:200px;max-height:200px;object-fit:contain;border-radius:12px;border:1px solid #E5E7EB;">
                        </div>
                        @endif

                        <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:24px;border:1px solid #E5E7EB;border-radius:8px;overflow:hidden;">
                            <tr style="background:#F9FAFB;">
                                <td style="padding:12px 16px;font-size:14px;font-weight:700;color:#1A1A2E;">{{ $product->name }}</td>
                                <td style="padding:12px 16px;font-size:16px;font-weight:700;color:#ee7f23;text-align:right;">KES {{ number_format($product->price, 0) }}</td>
                            </tr>
                        </table>

                        <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:24px;">
                            <tr>
                                <td align="center">
                                    <a href="{{ route('products.show', [$product->category, $product]) }}"
                                       style="display:inline-block;background:#ee7f23;color:#ffffff;font-size:14px;font-weight:600;padding:14px 32px;border-radius:8px;text-decoration:none;">
                                        Shop Now →
                                    </a>
                                </td>
                            </tr>
                        </table>

                        <p style="font-size:12px;color:#9CA3AF;text-align:center;margin:0;">
                            You subscribed to stock alerts for this product. If this was a mistake, simply ignore this email.
                        </p>

                    </td>
                </tr>

                <tr>
                    <td style="background:#F9FAFB;border-top:1px solid #E5E7EB;border-radius:0 0 12px 12px;padding:16px 32px;text-align:center;">
                        <p style="margin:0;font-size:12px;color:#9CA3AF;">Waterlift Energy Limited — Nairobi, Kenya</p>
                    </td>
                </tr>

            </table>
        </td>
    </tr>
</table>

</body>
</html>
