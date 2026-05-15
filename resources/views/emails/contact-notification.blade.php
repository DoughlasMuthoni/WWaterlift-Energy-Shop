<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>Contact Message from {{ $submission->name }}</title></head>
<body style="margin:0;padding:0;background:#f5f5f5;font-family:Inter,Arial,sans-serif;color:#1A1A2E;">

<table width="100%" cellpadding="0" cellspacing="0" style="background:#f5f5f5;padding:32px 16px;">
    <tr>
        <td align="center">
            <table width="100%" cellpadding="0" cellspacing="0" style="max-width:560px;">

                <tr>
                    <td style="background:#262261;border-radius:12px 12px 0 0;padding:20px 32px;">
                        <p style="margin:0;color:#ffffff;font-size:18px;font-weight:700;">New Contact Message</p>
                        <p style="margin:4px 0 0;color:rgba(255,255,255,0.7);font-size:13px;">via store.waterabundanceafrica.org</p>
                    </td>
                </tr>

                <tr>
                    <td style="background:#ffffff;padding:32px;">

                        <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:24px;border:1px solid #E5E7EB;border-radius:8px;overflow:hidden;">
                            <tr style="background:#F9FAFB;">
                                <td style="padding:9px 16px;font-size:13px;color:#6B7280;border-bottom:1px solid #E5E7EB;width:80px;">From</td>
                                <td style="padding:9px 16px;font-size:13px;font-weight:600;color:#1A1A2E;border-bottom:1px solid #E5E7EB;">{{ $submission->name }}</td>
                            </tr>
                            <tr>
                                <td style="padding:9px 16px;font-size:13px;color:#6B7280;border-bottom:1px solid #E5E7EB;">Email</td>
                                <td style="padding:9px 16px;font-size:13px;border-bottom:1px solid #E5E7EB;">
                                    <a href="mailto:{{ $submission->email }}" style="color:#262261;">{{ $submission->email }}</a>
                                </td>
                            </tr>
                            @if($submission->phone)
                            <tr style="background:#F9FAFB;">
                                <td style="padding:9px 16px;font-size:13px;color:#6B7280;border-bottom:1px solid #E5E7EB;">Phone</td>
                                <td style="padding:9px 16px;font-size:13px;color:#1A1A2E;border-bottom:1px solid #E5E7EB;">{{ $submission->phone }}</td>
                            </tr>
                            @endif
                            @if($submission->subject)
                            <tr>
                                <td style="padding:9px 16px;font-size:13px;color:#6B7280;">Subject</td>
                                <td style="padding:9px 16px;font-size:13px;color:#1A1A2E;">{{ $submission->subject }}</td>
                            </tr>
                            @endif
                        </table>

                        <h2 style="margin:0 0 10px;font-size:14px;font-weight:700;color:#6B7280;text-transform:uppercase;letter-spacing:0.5px;">Message</h2>
                        <div style="background:#F9FAFB;border:1px solid #E5E7EB;border-radius:8px;padding:16px;font-size:14px;color:#1A1A2E;line-height:1.7;white-space:pre-wrap;">{{ $submission->message }}</div>

                        <p style="margin:20px 0 0;font-size:13px;color:#9CA3AF;">
                            Reply directly to <a href="mailto:{{ $submission->email }}" style="color:#ee7f23;">{{ $submission->email }}</a> to respond.
                        </p>

                    </td>
                </tr>

                <tr>
                    <td style="background:#F9FAFB;border-top:1px solid #E5E7EB;border-radius:0 0 12px 12px;padding:14px 32px;text-align:center;">
                        <p style="margin:0;font-size:12px;color:#9CA3AF;">Waterlift Energy — Contact Form Notification</p>
                    </td>
                </tr>

            </table>
        </td>
    </tr>
</table>

</body>
</html>
