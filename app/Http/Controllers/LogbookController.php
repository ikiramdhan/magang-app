<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Task;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class LogbookController extends Controller
{
    private function data(Request $r): array
    {
        $me = auth()->user();
        $interns = $me->visibleInterns()->get();
        $intern = $interns->firstWhere('id', (int) $r->magang) ?? $interns->first();
        $mode = in_array($r->mode, ['harian', 'mingguan', 'bulanan']) ? $r->mode : 'bulanan';
        $ref = $r->filled('tanggal') ? Carbon::parse($r->tanggal) : today();
        [$from, $to] = match ($mode) {
            'harian' => [$ref->copy()->startOfDay(), $ref->copy()->endOfDay()],
            'mingguan' => [$ref->copy()->startOfWeek(), $ref->copy()->endOfWeek()],
            default => [$ref->copy()->startOfMonth(), $ref->copy()->endOfMonth()],
        };
        $rows = collect();
        $sum = ['hadir' => 0, 'terlambat' => 0, 'izin' => 0, 'alpa' => 0, 'tugas' => 0, 'selesai' => 0];
        if ($intern) {
            $atts = Attendance::where('user_id', $intern->id)->whereBetween('date', [$from->toDateString(), $to->toDateString()])->orderBy('date')->get();
            $tasks = Task::where('assigned_to', $intern->id)->whereBetween('task_date', [$from->toDateString(), $to->toDateString()])->get();
            $byDay = $tasks->groupBy(fn ($t) => $t->task_date->toDateString());
            $rows = $atts->map(fn ($a) => ['a' => $a, 'acts' => ($byDay[$a->date->toDateString()] ?? collect())->pluck('title')->implode('; ')]);
            $sum = [
                'hadir' => $atts->whereIn('status', ['hadir', 'terlambat'])->count(), 'terlambat' => $atts->where('status', 'terlambat')->count(),
                'izin' => $atts->whereIn('status', ['izin', 'sakit'])->count(), 'alpa' => $atts->where('status', 'alpa')->count(),
                'tugas' => $tasks->count(), 'selesai' => $tasks->where('status', 'selesai')->count(),
            ];
        }
        return compact('interns', 'intern', 'mode', 'ref', 'from', 'to', 'rows', 'sum');
    }

    public function index(Request $r)
    {
        return view('panel.logbook', $this->data($r));
    }

    public function print(Request $r)
    {
        return view('panel.logbook_print', $this->data($r));
    }

    public function csv(Request $r)
    {
        $d = $this->data($r);
        return response()->streamDownload(function () use ($d) {
            $o = fopen('php://output', 'w');
            fwrite($o, "\xEF\xBB\xBF");
            fputcsv($o, ['Tanggal', 'Masuk', 'Pulang', 'Kegiatan', 'Keterangan mentor', 'Paraf']);
            foreach ($d['rows'] as $x) {
                $a = $x['a'];
                fputcsv($o, [$a->date->format('d/m/Y'), $a->check_in_at?->format('H:i') ?? $a->statusLabel(), $a->check_out_at?->format('H:i'),
                    $x['acts'] ?: $a->note, $a->mentor_note, $a->signed ? 'Ya' : '']);
            }
            fclose($o);
        }, 'logbook-'.str($d['intern']?->name)->slug().'-'.$d['from']->format('Y-m').'.csv', ['Content-Type' => 'text/csv']);
    }

    public function note(Request $r, Attendance $attendance)
    {
        abort_unless(auth()->user()->canSee($attendance->user), 403);
        $d = $r->validate(['mentor_note' => 'nullable|max:200']);
        $attendance->update(['mentor_note' => $d['mentor_note'] ?? null, 'signed' => $r->boolean('signed')]);
        return back()->with('ok', 'Logbook diperbarui.');
    }
}
