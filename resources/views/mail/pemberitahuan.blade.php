<!doctype html>
<html lang="id"><body style="margin:0;background:#EEF4FF;font-family:Arial,Helvetica,sans-serif;color:#0F172A">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0"><tr><td align="center" style="padding:32px 16px">
 <table role="presentation" width="520" cellpadding="0" cellspacing="0" style="max-width:520px;width:100%;background:#fff;border-radius:20px;overflow:hidden">
  <tr><td style="background:#1D4ED8;background-image:linear-gradient(120deg,#4338CA,#1D4ED8);padding:24px 32px;color:#fff"><div style="font-size:14px;opacity:.85">Magang DIKP</div><div style="font-size:21px;font-weight:700;margin-top:4px">{{ $judul }}</div></td></tr>
  <tr><td style="padding:26px 32px;font-size:15px;line-height:1.6">
   <p style="margin:0 0 12px">Halo {{ $user->name }},</p>
   @if($isi)<p style="margin:0 0 22px;background:#F4F7FB;border-radius:12px;padding:14px 16px">{{ $isi }}</p>@endif
   <p style="margin:0"><a href="{{ $link }}" style="display:inline-block;background:#1D4ED8;color:#fff;text-decoration:none;font-weight:700;padding:13px 26px;border-radius:999px">Buka tugas</a></p>
  </td></tr>
 </table>
</td></tr></table>
</body></html>
