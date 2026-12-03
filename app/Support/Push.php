<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

/**
 * Web Push tanpa muatan (kosong). Layanan push hanya membangunkan service worker,
 * lalu service worker mengambil isi pemberitahuan dari /magang/notif.
 * Cukup tanda tangan VAPID (ES256), tanpa enkripsi muatan.
 */
class Push
{
    public static function b64(string $s): string
    {
        return rtrim(strtr(base64_encode($s), '+/', '-_'), '=');
    }

    /** @return array{0:string,1:string} [pem privat, kunci publik base64url] */
    public static function keys(): array
    {
        $pem = storage_path('app/vapid.pem'); $pub = storage_path('app/vapid.pub');
        if (! is_file($pem) || ! is_file($pub)) {
            $k = openssl_pkey_new(['curve_name' => 'prime256v1', 'private_key_type' => OPENSSL_KEYTYPE_EC]);
            openssl_pkey_export($k, $out);
            $d = openssl_pkey_get_details($k)['ec'];
            file_put_contents($pem, $out);
            file_put_contents($pub, self::b64("\x04".str_pad($d['x'], 32, "\0", STR_PAD_LEFT).str_pad($d['y'], 32, "\0", STR_PAD_LEFT)));
            @chmod($pem, 0600);
        }
        return [file_get_contents($pem), trim(file_get_contents($pub))];
    }

    public static function publicKey(): string { return self::keys()[1]; }

    public static function derToRaw(string $der): string
    {
        $o = 2;
        if (ord($der[1]) & 0x80) $o += ord($der[1]) & 0x7f;
        $rl = ord($der[$o + 1]); $r = substr($der, $o + 2, $rl); $o += 2 + $rl;
        $sl = ord($der[$o + 1]); $s = substr($der, $o + 2, $sl);
        return str_pad(ltrim($r, "\0"), 32, "\0", STR_PAD_LEFT).str_pad(ltrim($s, "\0"), 32, "\0", STR_PAD_LEFT);
    }

    public static function jwt(string $endpoint, string $pem, string $sub): string
    {
        $p = parse_url($endpoint);
        $in = self::b64(json_encode(['typ' => 'JWT', 'alg' => 'ES256'])).'.'.self::b64(json_encode([
            'aud' => $p['scheme'].'://'.$p['host'], 'exp' => time() + 12 * 3600, 'sub' => $sub,
        ]));
        openssl_sign($in, $sig, $pem, OPENSSL_ALGO_SHA256);
        return $in.'.'.self::b64(self::derToRaw($sig));
    }

    public static function send(User $u): void
    {
        [$pem, $pub] = self::keys();
        foreach (DB::table('push_subscriptions')->where('user_id', $u->id)->get() as $s) {
            try {
                $res = Http::timeout(8)->withHeaders([
                    'Authorization' => 'vapid t='.self::jwt($s->endpoint, $pem, 'mailto:'.config('mail.from.address')).', k='.$pub,
                    'TTL' => '86400', 'Urgency' => 'high',
                ])->send('POST', $s->endpoint, ['body' => '']);
                if (in_array($res->status(), [404, 410], true)) DB::table('push_subscriptions')->where('id', $s->id)->delete();
            } catch (\Throwable $e) {
                report($e);
            }
        }
    }
}
