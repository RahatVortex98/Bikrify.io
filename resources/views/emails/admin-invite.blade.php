<!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Admin invitation</title></head>
<body style="margin:0;padding:0;background:#f4f7ff;font-family:Poppins,Segoe UI,Arial,sans-serif;color:#334155;">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f4f7ff;"><tr><td align="center" style="padding:32px 12px;">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:520px;background:#ffffff;border:1px solid #e2e8f0;border-radius:14px;overflow:hidden;">
 <tr><td style="background:#12296b;padding:28px 32px;">
  <p style="margin:0;font-size:18px;font-weight:600;color:#ffffff;">Bikrify<span style="color:#f97316;">&nbsp;&#9679;</span></p>
  <h1 style="margin:18px 0 0;font-size:24px;line-height:32px;color:#ffffff;">You are invited</h1>
 </td></tr>
 <tr><td style="padding:28px 32px;font-size:14px;line-height:23px;">
  <p style="margin:0 0 20px;">{{ $invitation->inviter?->name ?? 'A Bikrify admin' }} invited you to manage Bikrify as an administrator.</p>
  <a href="{{ $url }}" style="display:inline-block;background:#c2410c;color:#ffffff;text-decoration:none;font-weight:600;padding:12px 24px;border-radius:8px;">Accept invitation</a>
  <p style="margin:20px 0 0;color:#64748b;">This link works once and expires on {{ $invitation->expires_at->timezone('Asia/Dhaka')->format('j M Y, g:i A') }} (Dhaka). If you did not expect it, ignore this email.</p>
  <p style="margin:14px 0 0;font-size:12px;color:#94a3b8;word-break:break-all;">{{ $url }}</p>
 </td></tr>
</table>
</td></tr></table>
</body></html>
