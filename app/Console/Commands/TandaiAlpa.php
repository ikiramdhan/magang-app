<?php

namespace App\Console\Commands;

use App\Models\Attendance;
use App\Models\User;
use App\Support\Config;
use Illuminate\Console\Command;

class TandaiAlpa extends Command
{
    protected $signature = 'absen:tandai-alpa {--tanggal=}';
    protected $description = 'Tandai alpa untuk anak magang aktif yang tidak absen pada hari kerja.';

    public function handle(): int
    {
        $date = $this->option('tanggal') ? \Carbon\Carbon::parse($this->option('tanggal')) : today();
        if (! in_array($date->dayOfWeekIso, Config::workDays(), true)) {
            $this->info('Bukan hari kerja.');
            return self::SUCCESS;
        }
        $n = 0;
        User::where('role', 'magang')->where('is_active', true)
            ->where(fn ($q) => $q->whereNull('start_date')->orWhere('start_date', '<=', $date))
            ->where(fn ($q) => $q->whereNull('end_date')->orWhere('end_date', '>=', $date))
            ->each(function ($u) use ($date, &$n) {
                $a = Attendance::firstOrCreate(['user_id' => $u->id, 'date' => $date->toDateString()], ['status' => 'alpa']);
                $n += $a->wasRecentlyCreated ? 1 : 0;
            });
        $this->info("{$n} alpa ditandai.");
        return self::SUCCESS;
    }
}
