<?php

namespace App\Support;

use App\Models\Attendance;
use App\Models\Task;
use App\Models\User;

/** Nilai magang 1-100 dari kehadiran, ketepatan jam, tugas, kualitas, dan ketepatan tenggat. */
class Nilai
{
    public const BOBOT = ['disiplin' => 25, 'terampil' => 25, 'ahli' => 25, 'hadir' => 25];
    public const NAMA = ['disiplin' => 'Kedisiplinan', 'terampil' => 'Keterampilan', 'ahli' => 'Keahlian', 'hadir' => 'Kehadiran'];
    public const KET = [
        'disiplin' => 'Datang tepat jam dan kumpulkan tugas sebelum tenggat',
        'terampil' => 'Tugas yang diselesaikan',
        'ahli' => 'Tugas diterima tanpa revisi',
        'hadir' => 'Masuk 1, izin atau sakit 0,5, alpa 0',
    ];
    public const KOLOM = ['terampil' => 'nilai_keterampilan', 'ahli' => 'nilai_keahlian'];

    public static function huruf(?int $n): string
    {
        return $n === null ? '-' : ($n >= 85 ? 'A' : ($n >= 70 ? 'B' : ($n >= 55 ? 'C' : 'D')));
    }

    public static function hitung(User $u): array
    {
        $from = $u->start_date?->copy() ?? ($u->created_at?->copy() ?? today());
        $to = $u->end_date && $u->end_date->lt(today()) ? $u->end_date->copy() : today();
        $from = $from->startOfDay();
        $work = Config::workDays() ?: [1, 2, 3, 4, 5];

        $att = Attendance::where('user_id', $u->id)->whereBetween('date', [$from->toDateString(), $to->toDateString()])->get()
            ->keyBy(fn ($a) => $a->date->toDateString());
        $kerja = 0; $kredit = 0.0; $masuk = 0; $telat = 0;
        for ($t = $from->copy(); $t->lte($to); $t->addDay()) {
            $a = $att[$t->toDateString()] ?? null;
            if (! in_array($t->dayOfWeekIso, $work) && ! $a) continue;
            $kerja++;
            if (! $a) continue;
            if (in_array($a->status, ['hadir', 'terlambat'])) { $kredit += 1; $masuk++; if ($a->status === 'terlambat') $telat++; }
            elseif (in_array($a->status, ['izin', 'sakit'])) $kredit += 0.5;
        }

        $tasks = Task::where('assigned_to', $u->id)->whereDate('task_date', '<=', $to->toDateString())->whereDate('task_date', '>=', $from->toDateString())->get();
        $selesai = $tasks->where('status', 'selesai');
        $denganTenggat = $selesai->filter(fn ($t) => $t->due_date && $t->submitted_at);

        $jam = $masuk ? 1 - $telat / $masuk : null;
        $tenggat = $denganTenggat->count() ? $denganTenggat->filter(fn ($t) => $t->submitted_at->toDateString() <= $t->due_date->toDateString())->count() / $denganTenggat->count() : null;
        $disiplin = collect([$jam, $tenggat])->filter(fn ($v) => $v !== null);
        $otomatis = [
            'terampil' => $tasks->count() ? $selesai->count() / $tasks->count() : null,
            'ahli' => $selesai->count() ? $selesai->where('revisions', 0)->count() / $selesai->count() : null,
        ];
        $sumber = [];
        foreach (self::KOLOM as $k => $col) {
            $sumber[$k] = $u->{$col} !== null ? 'mentor' : 'otomatis';
            if ($u->{$col} !== null) $otomatis[$k] = $u->{$col} / 100;
        }
        $skor = [
            'disiplin' => $disiplin->count() ? $disiplin->avg() : null,
            'terampil' => $otomatis['terampil'],
            'ahli' => $otomatis['ahli'],
            'hadir' => $kerja ? $kredit / $kerja : null,
        ];
        $w = 0; $sum = 0;
        foreach ($skor as $k => $v) if ($v !== null) { $w += self::BOBOT[$k]; $sum += $v * self::BOBOT[$k]; }
        $total = $w ? max(1, min(100, (int) round($sum / $w * 100))) : null;

        return ['total' => $total, 'huruf' => self::huruf($total), 'bagian' => $skor, 'sumber' => $sumber,
            'info' => ['kerja' => $kerja, 'masuk' => $masuk, 'telat' => $telat, 'tugas' => $tasks->count(), 'selesai' => $selesai->count(),
                'revisi' => $selesai->where('revisions', '>', 0)->count(), 'dari' => $from, 'sampai' => $to],
            'lengkap' => $w === array_sum(self::BOBOT)];
    }
}
