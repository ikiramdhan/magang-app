<?php

namespace App\Support;

use App\Mail\Pemberitahuan;
use App\Models\Notif;
use App\Models\User;
use Illuminate\Support\Facades\Mail;

/** Pemberitahuan ke anak magang: dicatat di aplikasi, dikirim lewat push dan email. Kegagalan kirim tidak menggagalkan proses utama. */
class Notify
{
    public static function to(User $u, string $title, ?string $body, string $url = '/magang'): void
    {
        try {
            $n = Notif::create(['user_id' => $u->id, 'title' => $title, 'body' => $body, 'url' => $url]);
        } catch (\Throwable $e) {
            report($e);
            return;
        }
        $open = '/magang/notif/'.$n->id.'/buka';
        try { Push::send($u); } catch (\Throwable $e) { report($e); }
        try { Mail::to($u->email)->send(new Pemberitahuan($u, $title, $body, url($open))); } catch (\Throwable $e) { report($e); }
    }
}
