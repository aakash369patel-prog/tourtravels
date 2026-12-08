<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $subject ?? config('app.name') }}</title>
</head>
<body style="margin:0;padding:0;background:#f4f6f8;font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;color:#1a1d21;">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f4f6f8;padding:24px 12px;">
    <tr>
        <td align="center">
            <table role="presentation" width="600" cellpadding="0" cellspacing="0" style="max-width:600px;width:100%;background:#ffffff;border-radius:12px;overflow:hidden;border:1px solid #e5e8ec;">
                <tr>
                    <td style="background:linear-gradient(135deg,#0d9488,#0369a1);padding:20px 24px;">
                        <p style="margin:0;font-size:13px;color:rgba(255,255,255,0.85);letter-spacing:0.04em;text-transform:uppercase;">{{ config('app.name') }}</p>
                        <h1 style="margin:8px 0 0;font-size:22px;color:#ffffff;font-weight:700;">@yield('heading')</h1>
                    </td>
                </tr>
                <tr>
                    <td style="padding:24px;font-size:15px;line-height:1.55;">
                        @yield('content')
                    </td>
                </tr>
                <tr>
                    <td style="padding:16px 24px;background:#f8fafc;border-top:1px solid #e5e8ec;font-size:12px;color:#64748b;">
                        @yield('footer', config('app.name').' · Tour &amp; travel enquiries')
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>
</body>
</html>