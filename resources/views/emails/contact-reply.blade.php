<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>আপনার বার্তার উত্তর</title>
</head>
<body style="margin:0;padding:0;background:#f5f5f5;font-family:'Segoe UI',Tahoma,Arial,sans-serif;color:#1a1a1a;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f5f5f5;padding:24px 0;">
        <tr>
            <td align="center">
                <table role="presentation" width="600" cellpadding="0" cellspacing="0" style="max-width:600px;width:100%;background:#ffffff;border-top:4px solid #E02020;">
                    <tr>
                        <td style="padding:20px 24px;border-bottom:1px solid #e0e0e0;">
                            <a href="{{ url('/') }}" style="font-size:24px;font-weight:bold;color:#E02020;text-decoration:none;">{{ config('app.name') }}</a>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:24px;font-size:14px;line-height:1.8;">
                            <p style="margin:0 0 12px;">প্রিয় {{ $contact->name }},</p>
                            <p style="margin:0 0 12px;">আপনার বার্তার উত্তর নিচে দেওয়া হলো।</p>
                            <div style="margin:0 0 16px;padding:16px;background:#f9f9f9;border-left:3px solid #E02020;white-space:pre-line;">{{ $contact->reply }}</div>
                            <p style="margin:16px 0 0;font-size:12px;color:#999;border-top:1px solid #eee;padding-top:12px;">
                                আপনার মূল বার্তা: {{ Str::limit($contact->message, 300) }}
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:16px 24px;background:#0d0d0d;color:#999;font-size:11px;text-align:center;">
                            &copy; {{ now()->year }} {{ config('app.name') }}
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
