<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/** Simpan unggahan; foto dikecilkan dan dikompres jadi JPEG supaya hemat penyimpanan. */
class Img
{
    /** @return array{path:string,mime:string} */
    public static function save(UploadedFile $f, string $dir, string $disk, int $max = 1600, int $quality = 78): array
    {
        $raw = fn () => ['path' => $f->store($dir, $disk), 'mime' => $f->getClientMimeType()];

        if (! function_exists('imagecreatefromstring') || ! in_array($f->getMimeType(), ['image/jpeg', 'image/png', 'image/webp'], true)) {
            return $raw();
        }
        @ini_set('memory_limit', '256M');
        $src = @file_get_contents($f->getRealPath());
        $im = $src ? @imagecreatefromstring($src) : false;
        if (! $im) return $raw();

        if ($f->getMimeType() === 'image/jpeg' && function_exists('exif_read_data')) {
            $o = @exif_read_data($f->getRealPath())['Orientation'] ?? 1;
            $rot = [3 => 180, 6 => -90, 8 => 90][$o] ?? 0;
            if ($rot && ($r = imagerotate($im, $rot, 0))) $im = $r;
        }

        [$w, $h] = [imagesx($im), imagesy($im)];
        $k = min(1, $max / max($w, $h));
        $nw = max(1, (int) round($w * $k)); $nh = max(1, (int) round($h * $k));
        $out = imagecreatetruecolor($nw, $nh);
        imagefill($out, 0, 0, imagecolorallocate($out, 255, 255, 255));
        imagecopyresampled($out, $im, 0, 0, 0, 0, $nw, $nh, $w, $h);
        imageinterlace($out, true);

        ob_start();
        imagejpeg($out, null, $quality);
        $jpg = ob_get_clean();
        imagedestroy($im); imagedestroy($out);

        if (! $jpg || (strlen($jpg) >= strlen($src) && $k === 1)) return $raw();

        $path = trim($dir, '/').'/'.Str::random(40).'.jpg';
        Storage::disk($disk)->put($path, $jpg);
        return ['path' => $path, 'mime' => 'image/jpeg'];
    }
}
