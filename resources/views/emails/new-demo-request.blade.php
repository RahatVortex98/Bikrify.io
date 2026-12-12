<!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>New demo request</title></head>
<body style="margin:0;padding:0;background:#f4f7ff;font-family:Poppins,Segoe UI,Arial,sans-serif;color:#334155;">
<div style="display:none;max-height:0;overflow:hidden;">{{ $lead->name }} asked for a demo. Phone {{ $lead->phone }}.</div>
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f4f7ff;"><tr><td align="center" style="padding:32px 12px;">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:560px;background:#ffffff;border-radius:14px;overflow:hidden;border:1px solid #e2e8f0;">
 <tr><td style="background:#12296b;padding:28px 32px;">
  <p style="margin:0;font-size:18px;font-weight:600;color:#ffffff;">Bikrify<span style="color:#f97316;">&nbsp;&#9679;</span></p>
  <h1 style="margin:18px 0 0;font-size:24px;line-height:32px;color:#ffffff;">New demo request</h1>
  <p style="margin:6px 0 0;font-size:14px;color:#c7d2fe;">Received {{ $lead->created_at->timezone('Asia/Dhaka')->format('j M Y, g:i A') }} (Dhaka)</p>
 </td></tr>
 <tr><td style="padding:24px 32px 8px;">
  <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="font-size:14px;line-height:22px;">
   @foreach(['Name'=>$lead->name,'Phone'=>$lead->phone,'Email'=>$lead->email,'Business'=>$lead->business,'Needs'=>$lead->service] as $label=>$value)
    <tr><td style="width:110px;padding:10px 0;border-bottom:1px solid #eef2f7;color:#64748b;vertical-align:top;">{{ $label }}</td>
     <td style="padding:10px 0;border-bottom:1px solid #eef2f7;color:#12296b;font-weight:600;word-break:break-word;">{{ $value ?: 'Not given' }}</td></tr>
   @endforeach
  </table>
  @if($lead->message)
   <p style="margin:18px 0 0;padding:14px 16px;background:#f4f7ff;border-left:4px solid #f97316;border-radius:6px;font-size:14px;line-height:22px;white-space:pre-line;">{{ $lead->message }}</p>
  @endif
 </td></tr>
 <tr><td style="padding:20px 32px 32px;">
  <a href="https://wa.me/{{ $whatsapp }}" style="display:inline-block;margin:0 8px 8px 0;background:#c2410c;color:#ffffff;text-decoration:none;font-size:14px;font-weight:600;padding:12px 22px;border-radius:8px;">Reply on WhatsApp</a>
  <a href="{{ route('leads') }}" style="display:inline-block;margin:0 0 8px;border:1px solid #1e3a8a;color:#1e3a8a;text-decoration:none;font-size:14px;font-weight:600;padding:11px 22px;border-radius:8px;">Open in admin</a>
 </td></tr>
</table>
<p style="margin:16px 0 0;font-size:12px;color:#94a3b8;">Sent to Bikrify admins because someone used the website demo form.</p>
</td></tr></table>
</body></html>
