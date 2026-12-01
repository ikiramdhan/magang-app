<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Support\Config;
use Illuminate\Http\Request;

class AbsensiController extends Controller
{
    private function rows(Request $r): array
    {
        $date = $r->filled('tanggal') ? \Carbon\Carbon::parse($r->tanggal) : today();
        $interns = auth()->user()->visibleInterns()->get();
        $att = Attendance::whereIn('user_id', $interns->pluck('id'))->whereDate('date', $date)->get()->keyBy('user_id');
        return [$date, $interns->map(fn ($i) => ['u' => $i, 'a' => $att[$i->id] ?? null])];
    }

    public function index(Request $r)
    {
        [$date, $rows] = $this->rows($r);
        return view('panel.absensi', ['date' => $date, 'rows' => $rows, 'cfg' => Config::all(), 'ready' => Config::officeReady()]);
    }

    public function csv(Request $r)
    {
        [$date, $rows] = $this->rows($r);
        return response()->streamDownload(function () use ($rows) {
            $o = fopen('php://output', 'w');
            fwrite($o, "\xEF\xBB\xBF");
            fputcsv($o, ['Nama', 'Masuk', 'Pulang', 'Status', 'Jarak masuk (m)']);
            foreach ($rows as $x) {
                fputcsv($o, [$x['u']->name, $x['a']?->check_in_at?->format('H:i'), $x['a']?->check_out_at?->format('H:i'),
                    $x['a']?->statusLabel() ?? 'Belum absen', $x['a']?->in_distance]);
            }
            fclose($o);
        }, 'absensi-'.$date->format('Y-m-d').'.csv', ['Content-Type' => 'text/csv']);
    }
}
