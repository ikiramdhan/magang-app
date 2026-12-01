<?php

namespace App\Support;

use App\Models\Setting;

/** Pengaturan absensi yang diisi admin (koordinat, radius, jam kerja). */
class Config
{
    public const DEFAULTS = [
        'office_name' => 'Puspem',
        'office_lat' => '',
        'office_lng' => '',
        'radius' => '200',
        'max_accuracy' => '100',
        'selfie_required' => '1',
        'work_start' => '',
        'late_after' => '',
        'earliest_out' => '',
        'work_days' => '1,2,3,4,5',
    ];

    private static ?array $cache = null;

    public static function all(): array
    {
        return self::$cache ??= array_merge(self::DEFAULTS, Setting::pluck('value', 'key')->all());
    }

    public static function get(string $key): ?string
    {
        return self::all()[$key] ?? null;
    }

    public static function set(array $values): void
    {
        foreach ($values as $k => $v) {
            Setting::updateOrCreate(['key' => $k], ['value' => (string) $v]);
        }
        self::$cache = null;
    }

    public static function officeReady(): bool
    {
        return self::get('office_lat') !== '' && self::get('office_lng') !== '';
    }

    public static function workDays(): array
    {
        return array_filter(array_map('intval', explode(',', (string) self::get('work_days'))));
    }

    /** Jarak dua titik dalam meter (haversine). */
    public static function distance(float $lat1, float $lng1, float $lat2, float $lng2): int
    {
        $r = 6371000;
        $a = sin(deg2rad($lat2 - $lat1) / 2) ** 2
            + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin(deg2rad($lng2 - $lng1) / 2) ** 2;
        return (int) round($r * 2 * atan2(sqrt($a), sqrt(1 - $a)));
    }
}
