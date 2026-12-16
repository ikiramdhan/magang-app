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

    private function rekapData(Request $r): array
    {
        $ref = $r->filled('bulan') ? \Carbon\Carbon::parse($r->bulan.'-01') : today()->startOfMonth();
        $from = $ref->copy()->startOfMonth();
        $to = $ref->copy()->endOfMonth();
        $work = Config::workDays() ?: [1, 2, 3, 4, 5];
        $interns = auth()->user()->visibleInterns()->get();
        $att = Attendance::whereIn('user_id', $interns->pluck('id'))->whereBetween('date', [$from->toDateString(), $to->toDateString()])->get()
            ->groupBy('user_id')->map(fn ($g) => $g->keyBy(fn ($a) => $a->date->toDateString()));
        $rows = $interns->map(function ($u) use ($from, $to, $work, $att) {
            $mine = $att[$u->id] ?? collect();
            $s = ['masuk' => 0, 'terlambat' => 0, 'izin' => 0, 'sakit' => 0, 'alpa' => 0, 'libur' => 0, 'kosong' => 0, 'kerja' => 0];
            $days = [];
            for ($t = $from->copy(); $t->lte($to); $t->addDay()) {
                $k = $t->toDateString();
                $a = $mine[$k] ?? null;
                $inPeriod = (! $u->start_date || $t->gte($u->start_date)) && (! $u->end_date || $t->lte($u->end_date));
                $isWork = in_array($t->dayOfWeekIso, $work);
                if ($a) {
                    $c = match ($a->status) { 'hadir' => 'h', 'terlambat' => 't', 'izin' => 'z', 'sakit' => 's', default => 'a' };
                    match ($a->status) { 'hadir' => $s['masuk']++, 'terlambat' => [$s['masuk']++, $s['terlambat']++], 'izin' => $s['izin']++, 'sakit' => $s['sakit']++, default => $s['alpa']++ };
                } elseif (! $inPeriod || $t->gt(today())) { $c = 'x'; }
                elseif (! $isWork) { $c = 'l'; $s['libur']++; }
                else { $c = 'n'; $s['kosong']++; }
                if ($inPeriod && $isWork && $t->lte(today())) $s['kerja']++;
                $days[] = ['d' => $t->day, 'c' => $c, 'date' => $k, 'st' => $a?->status ?? '', 'in' => $a?->check_in_at?->format('H:i') ?? '', 'out' => $a?->check_out_at?->format('H:i') ?? '', 'edit' => $inPeriod && $t->lte(today()), 'l' => $t->translatedFormat('D, d M').' · '.($a?->statusLabel() ?? match ($c) { 'l' => 'Libur', 'n' => 'Belum tercatat', default => '-' })];
            }
            $s['persen'] = $s['kerja'] ? min(100, (int) round($s['masuk'] / $s['kerja'] * 100)) : null;
            return ['u' => $u, 's' => $s, 'days' => $days];
        });
        return [$ref, $rows];
    }

    public function rekap(Request $r)
    {
        [$ref, $rows] = $this->rekapData($r);
        return view('panel.absensi_rekap', ['ref' => $ref, 'rows' => $rows]);
    }

    public function ubah(Request $r)
    {
        $d = $r->validate([
            'user_id' => 'required|integer', 'date' => 'required|date|before_or_equal:today',
            'status' => 'required|in:hadir,terlambat,izin,sakit,alpa,kosong',
            'jam_masuk' => 'nullable|date_format:H:i', 'jam_pulang' => 'nullable|date_format:H:i',
        ]);
        abort_unless(auth()->user()->visibleInterns()->where('users.id', $d['user_id'])->exists(), 403);
        $day = \Carbon\Carbon::parse($d['date'])->startOfDay();
        $q = Attendance::where('user_id', $d['user_id'])->whereDate('date', $day);
        if ($d['status'] === 'kosong') {
            $q->delete();
            return back()->with('ok', $day->translatedFormat('d M').' dikembalikan ke belum tercatat.');
        }
        $masuk = in_array($d['status'], ['hadir', 'terlambat']);
        $in = $masuk ? ($d['jam_masuk'] ?: (Config::get('work_start') ?: '08:00')) : null;
        $data = [
            'status' => $d['status'],
            'check_in_at' => $in ? $day->copy()->setTimeFromTimeString($in) : null,
            'check_out_at' => ($masuk && ! empty($d['jam_pulang'])) ? $day->copy()->setTimeFromTimeString($d['jam_pulang']) : null,
            'note' => 'Diubah manual oleh '.auth()->user()->name,
        ];
        $a = $q->first();
        $a ? $a->update($data) : Attendance::create($data + ['user_id' => $d['user_id'], 'date' => $day->toDateString()]);
        return back()->with('ok', 'Absensi '.$day->translatedFormat('d M').' disimpan.');
    }

    public function isiKosong(Request $r)
    {
        $d = $r->validate(['user_id' => 'required|integer', 'bulan' => 'required|date_format:Y-m']);
        $u = auth()->user()->visibleInterns()->where('users.id', $d['user_id'])->firstOrFail();
        $from = \Carbon\Carbon::parse($d['bulan'].'-01')->startOfMonth();
        $to = $from->copy()->endOfMonth();
        if ($to->gt(today())) $to = today();
        $work = Config::workDays() ?: [1, 2, 3, 4, 5];
        $in = Config::get('work_start') ?: '08:00';
        $n = 0;
        for ($t = $from->copy(); $t->lte($to); $t->addDay()) {
            if (! in_array($t->dayOfWeekIso, $work)) continue;
            if (($u->start_date && $t->lt($u->start_date)) || ($u->end_date && $t->gt($u->end_date))) continue;
            if (Attendance::where('user_id', $u->id)->whereDate('date', $t)->exists()) continue;
            Attendance::create(['user_id' => $u->id, 'date' => $t->toDateString(), 'status' => 'hadir',
                'check_in_at' => $t->copy()->setTimeFromTimeString($in), 'note' => 'Diisi manual oleh '.auth()->user()->name]);
            $n++;
        }
        return back()->with('ok', $n ? "$n hari belum tercatat ditandai hadir untuk {$u->name}." : 'Tidak ada hari kosong.');
    }

    public function nilai()
    {
        $rows = auth()->user()->visibleInterns()->get()->map(fn ($u) => ['u' => $u, 'n' => \App\Support\Nilai::hitung($u)]);
        return view('panel.nilai', ['rows' => $rows]);
    }

    public function nilaiSimpan(Request $r, \App\Models\User $user)
    {
        abort_unless(auth()->user()->visibleInterns()->where('users.id', $user->id)->exists(), 403);
        $d = $r->validate(['nilai_keterampilan' => 'nullable|integer|between:1,100', 'nilai_keahlian' => 'nullable|integer|between:1,100']);
        $user->forceFill(['nilai_keterampilan' => $d['nilai_keterampilan'] ?? null, 'nilai_keahlian' => $d['nilai_keahlian'] ?? null])->save();
        return back()->with('ok', 'Nilai '.$user->name.' disimpan.');
    }

    public function rekapCsv(Request $r)
    {
        [$ref, $rows] = $this->rekapData($r);
        return response()->streamDownload(function () use ($rows) {
            $o = fopen('php://output', 'w');
            fwrite($o, "\xEF\xBB\xBF");
            fputcsv($o, ['Nama', 'Hari kerja', 'Masuk', 'Terlambat', 'Izin', 'Sakit', 'Alpa', 'Libur', 'Belum tercatat', 'Kehadiran (%)']);
            foreach ($rows as $x) { $s = $x['s'];
                fputcsv($o, [$x['u']->name, $s['kerja'], $s['masuk'], $s['terlambat'], $s['izin'], $s['sakit'], $s['alpa'], $s['libur'], $s['kosong'], $s['persen']]); }
            fclose($o);
        }, 'rekap-absensi-'.$ref->format('Y-m').'.csv', ['Content-Type' => 'text/csv']);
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

    public function riwayatForm(Request $r)
    {
        $interns = auth()->user()->visibleInterns()->get();
        return view('panel.absensi_riwayat', ['interns' => $interns, 'cfg' => Config::all()]);
    }

    public function riwayatSave(Request $r)
    {
        $d = $r->validate([
            'interns' => 'required|array|min:1', 'interns.*' => 'integer',
            'mulai' => 'required|date', 'selesai' => 'required|date|after_or_equal:mulai',
            'jam_masuk' => 'required|date_format:H:i', 'jam_pulang' => 'nullable|date_format:H:i',
            'libur' => 'nullable|string|max:2000',
        ], ['interns.required' => 'Pilih minimal satu anak magang.', 'selesai.after_or_equal' => 'Tanggal selesai harus sesudah tanggal mulai.']);

        $allowed = auth()->user()->visibleInterns()->pluck('id')->all();
        $ids = array_values(array_intersect($d['interns'], $allowed));
        abort_if(! $ids, 403);

        $start = \Carbon\Carbon::parse($d['mulai'])->startOfDay();
        $end = \Carbon\Carbon::parse($d['selesai'])->startOfDay();
        if ($end->gt(today())) $end = today();
        $libur = collect(preg_split('/[\s,;]+/', (string) ($d['libur'] ?? ''), -1, PREG_SPLIT_NO_EMPTY))
            ->map(fn ($x) => rescue(fn () => \Carbon\Carbon::parse($x)->toDateString(), null, false))->filter()->all();
        $work = Config::workDays() ?: [1, 2, 3, 4, 5];
        $late = Config::get('late_after');
        $status = ($late && $d['jam_masuk'] > $late) ? 'terlambat' : 'hadir';

        $baru = 0; $ada = 0;
        foreach ($ids as $id) {
            for ($t = $start->copy(); $t->lte($end); $t->addDay()) {
                if (! in_array($t->dayOfWeekIso, $work) || in_array($t->toDateString(), $libur)) continue;
                if (Attendance::where('user_id', $id)->whereDate('date', $t)->exists()) { $ada++; continue; }
                Attendance::create([
                    'user_id' => $id, 'date' => $t->toDateString(), 'status' => $status,
                    'check_in_at' => $t->copy()->setTimeFromTimeString($d['jam_masuk']),
                    'check_out_at' => ! empty($d['jam_pulang']) ? $t->copy()->setTimeFromTimeString($d['jam_pulang']) : null,
                    'note' => 'Diisi manual oleh '.auth()->user()->name,
                ]);
                $baru++;
            }
        }
        return redirect('/panel/absensi')->with('ok', "$baru hari absensi ditambahkan".($ada ? ", $ada hari dilewati karena sudah ada." : '.'));
    }
}
