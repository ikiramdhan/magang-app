<!doctype html>
<html lang="id"><body style="margin:0;background:#EEF4FF;font-family:Arial,Helvetica,sans-serif;color:#0F172A">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0"><tr><td align="center" style="padding:32px 16px">
 <table role="presentation" width="520" cellpadding="0" cellspacing="0" style="max-width:520px;width:100%;background:#fff;border-radius:20px;overflow:hidden">
  <tr><td style="background:#1D4ED8;background-image:linear-gradient(120deg,#4338CA,#1D4ED8);padding:28px 32px;color:#fff"><div style="font-size:14px;opacity:.85">Magang DIKP</div><div style="font-size:22px;font-weight:700;margin-top:4px">Akun kamu sudah dibuat</div></td></tr>
  <tr><td style="padding:28px 32px;font-size:15px;line-height:1.6">
   <p style="margin:0 0 12px">Halo {{ $user->name }},</p>
   <p style="margin:0 0 20px">Akun Magang DIKP kamu sudah didaftarkan. Klik tombol di bawah untuk membuat password, lalu masuk.</p>
   <p style="margin:0 0 24px"><a href="{{ $link }}" style="display:inline-block;background:#1D4ED8;color:#fff;text-decoration:none;font-weight:700;padding:14px 28px;border-radius:999px">Buat password</a></p>
   <table role="presentation" cellpadding="0" cellspacing="0" style="font-size:14px;background:#F4F7FB;border-radius:12px;width:100%"><tr><td style="padding:14px 16px;color:#475569">Email masuk<br><b style="color:#0F172A">{{ $user->email }}</b></td></tr></table>
   <p style="margin:20px 0 0;font-size:13px;color:#475569">Link berlaku {{ $berlakuHari }} hari dan hanya bisa dipakai sekali. Kalau sudah kedaluwarsa, minta admin mengirim ulang undangan.</p>
   <p style="margin:16px 0 0;font-size:12px;color:#64748B;word-break:break-all">Kalau tombol tidak berfungsi, salin alamat ini ke browser:<br>{{ $link }}</p>
  </td></tr>
 </table>
</td></tr></table>
</body></html>
