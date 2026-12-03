<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Task;
use App\Models\TaskFile;
use App\Support\Config;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/** Semua halaman untuk anak magang (PWA mobile). */
class MagangController extends Controller
{
    public function home()
    {
        $u = auth()->user();
        $today = Attendance::where('user_id', $u->id)->whereDate('date', today())->first();
        $tasks = Task::where('assigned_to', $u->id)
            ->where(fn ($q) => $q->whereDate('task_date', today())->orWhereIn('status', ['belum', 'dikerjakan', 'revisi']))
            ->orderByRaw("FIELD(status,'revisi','dikerjakan','belum','review','selesai')")
            ->get();
        return view('magang.home', [
            'att' => $today, 'tasks' => $tasks, 'notifs' => \App\Models\Notif::where('user_id', $u->id)->whereNull('read_at')->latest('id')->limit(5)->get(), 'cfg' => Config::all(), 'ready' => Config::officeReady(),
            'count' => [
                'selesai' => $tasks->where('status', 'selesai')->count(),
                'dikerjakan' => $tasks->whereIn('status', ['dikerjakan', 'belum', 'revisi'])->count(),
                'review' => $tasks->where('status', 'review')->count(),
            ],
        ]);
    }

    public function absen(Request $r)
    {
        $u = auth()->user();
        $r->validate([
            'type' => 'required|in:masuk,pulang',
            'lat' => 'required|numeric|between:-90,90',
            'lng' => 'required|numeric|between:-180,180',
            'accuracy' => 'required|numeric|min:0',
            'selfie' => (Config::get('selfie_required') === '1' ? 'required' : 'nullable').'|image|max:6144',
        ], ['selfie.required' => 'Swafoto wajib diambil.']);

        if (! Config::officeReady()) {
            return back()->withErrors(['absen' => 'Lokasi absensi belum diatur admin.']);
        }
        if ($r->accuracy > (float) Config::get('max_accuracy')) {
            return back()->withErrors(['absen' => 'Sinyal GPS kurang akurat ('.round($r->accuracy).' m). Coba lagi di tempat terbuka.']);
        }
        $dist = Config::distance((float) $r->lat, (float) $r->lng, (float) Config::get('office_lat'), (float) Config::get('office_lng'));
        if ($dist > (int) Config::get('radius')) {
            return back()->withErrors(['absen' => "Kamu di luar area absensi ({$dist} m dari ".Config::get('office_name').', batas '.Config::get('radius').' m).']);
        }
        $path = $r->hasFile('selfie') ? \App\Support\Img::save($r->file('selfie'), 'selfie/'.today()->format('Y-m'), 'local', 800, 72)['path'] : null;
        $att = Attendance::firstOrNew(['user_id' => $u->id, 'date' => today()->toDateString()]);

        if ($r->type === 'masuk') {
            if ($att->check_in_at) return back()->withErrors(['absen' => 'Kamu sudah absen masuk hari ini.']);
            $late = Config::get('late_after');
            $att->fill([
                'status' => ($late && now()->format('H:i') > $late) ? 'terlambat' : 'hadir',
                'check_in_at' => now(), 'in_lat' => $r->lat, 'in_lng' => $r->lng,
                'in_distance' => $dist, 'in_accuracy' => round($r->accuracy), 'in_selfie' => $path,
            ])->save();
            return back()->with('ok', 'Absen masuk tercatat pukul '.now()->format('H:i').'.');
        }

        if (! $att->check_in_at) return back()->withErrors(['absen' => 'Absen masuk dulu sebelum pulang.']);
        if ($att->check_out_at) return back()->withErrors(['absen' => 'Kamu sudah absen pulang.']);
        $early = Config::get('earliest_out');
        if ($early && now()->format('H:i') < $early) {
            return back()->withErrors(['absen' => "Absen pulang baru bisa mulai pukul {$early}."]);
        }
        $att->fill(['check_out_at' => now(), 'out_lat' => $r->lat, 'out_lng' => $r->lng, 'out_distance' => $dist, 'out_selfie' => $path])->save();
        return back()->with('ok', 'Absen pulang tercatat pukul '.now()->format('H:i').'.');
    }

    public function izin(Request $r)
    {
        $d = $r->validate(['status' => 'required|in:izin,sakit', 'note' => 'required|string|max:200']);
        $att = Attendance::firstOrNew(['user_id' => auth()->id(), 'date' => today()->toDateString()]);
        if ($att->check_in_at) return back()->withErrors(['absen' => 'Kamu sudah absen hari ini.']);
        $att->fill(['status' => $d['status'], 'note' => $d['note']])->save();
        return back()->with('ok', 'Keterangan '.$d['status'].' tercatat.');
    }

    public function storeTask(Request $r)
    {
        $d = $r->validate(['title' => 'required|max:150', 'description' => 'nullable|max:2000', 'priority' => 'required|in:rendah,sedang,tinggi']);
        Task::create($d + ['assigned_to' => auth()->id(), 'created_by' => auth()->id(), 'source' => 'self', 'status' => 'belum', 'task_date' => today()]);
        return back()->with('ok', 'Tugas ditambahkan.');
    }

    public function task(Task $task)
    {
        abort_unless($task->assigned_to === auth()->id(), 403);
        return view('magang.task', ['task' => $task->load('files', 'creator')]);
    }

    public function updateTask(Request $r, Task $task)
    {
        abort_unless($task->assigned_to === auth()->id(), 403);
        abort_if($task->status === 'selesai' || $task->status === 'review', 403);
        $r->validate(['action' => 'required|in:mulai,kirim', 'intern_note' => 'nullable|max:1000', 'bukti.*' => 'file|max:10240']);

        if ($r->action === 'mulai') {
            $task->update(['status' => 'dikerjakan']);
            return back()->with('ok', 'Tugas dimulai.');
        }
        $task->update(['status' => 'review', 'intern_note' => $r->intern_note, 'submitted_at' => now()]);
        foreach ($r->file('bukti', []) as $f) {
            $sv = \App\Support\Img::save($f, 'tugas/'.$task->id, 'public');
            $task->files()->create(['kind' => 'bukti', 'path' => $sv['path'], 'name' => $f->getClientOriginalName(), 'mime' => $sv['mime']]);
        }
        return redirect('/magang')->with('ok', 'Tugas dikirim untuk di-review.');
    }

    public function profile()
    {
        return view('magang.profile', ['u' => auth()->user()->load('mentors'), 'p' => auth()->user()->periodProgress()]);
    }

    public function history()
    {
        $u = auth()->user();
        $rows = Attendance::where('user_id', $u->id)->orderByDesc('date')->limit(31)->get();
        return view('magang.history', ['rows' => $rows, 'sum' => [
            'hadir' => $rows->whereIn('status', ['hadir', 'terlambat'])->count(),
            'terlambat' => $rows->where('status', 'terlambat')->count(),
            'izin' => $rows->whereIn('status', ['izin', 'sakit'])->count(),
            'alpa' => $rows->where('status', 'alpa')->count(),
        ]]);
    }

    public function password(Request $r)
    {
        $d = $r->validate(['current_password' => 'required|current_password', 'password' => 'required|min:8|confirmed'],
            ['current_password.current_password' => 'Password lama salah.', 'password.confirmed' => 'Konfirmasi password tidak sama.']);
        $r->user()->update(['password' => $d['password']]);
        return back()->with('ok', 'Password diganti.');
    }

    public function photo(Request $r)
    {
        $r->validate(['photo' => 'required|image|max:4096']);
        $u = auth()->user();
        if ($u->avatar) Storage::disk('public')->delete($u->avatar);
        $u->update(['avatar' => \App\Support\Img::save($r->file('photo'), 'avatar', 'public', 512, 82)['path']]);
        return back()->with('ok', 'Foto profil diperbarui.');
    }

    public function deletePhoto()
    {
        $u = auth()->user();
        if ($u->avatar) Storage::disk('public')->delete($u->avatar);
        $u->update(['avatar' => null]);
        return back()->with('ok', 'Foto profil dihapus.');
    }

    /** Berkas selfie bersifat privat: hanya pemilik dan mentornya. */
    public function selfie(Attendance $attendance, string $type)
    {
        $u = auth()->user();
        abort_unless($u->id === $attendance->user_id || ($u->isMentor() && $u->canSee($attendance->user)), 403);
        $path = $type === 'pulang' ? $attendance->out_selfie : $attendance->in_selfie;
        abort_unless($path && Storage::disk('local')->exists($path), 404);
        return Storage::disk('local')->response($path);
    }

    /* ---- Pemberitahuan ---- */

    public function notifTerbaru()
    {
        $n = \App\Models\Notif::where('user_id', auth()->id())->whereNull('read_at')->latest('id')->first();
        return response()->json($n ? ['id' => $n->id, 'title' => $n->title, 'body' => $n->body, 'url' => '/magang/notif/'.$n->id.'/buka'] : null)
            ->header('Cache-Control', 'no-store');
    }

    public function notifBuka(\App\Models\Notif $notif)
    {
        abort_unless($notif->user_id === auth()->id(), 403);
        $notif->update(['read_at' => $notif->read_at ?? now()]);
        return redirect($notif->url);
    }

    public function notifBacaSemua()
    {
        \App\Models\Notif::where('user_id', auth()->id())->whereNull('read_at')->update(['read_at' => now()]);
        return back();
    }

    public function pushDaftar(Request $r)
    {
        $d = $r->validate(['endpoint' => 'required|url|max:1000']);
        \Illuminate\Support\Facades\DB::table('push_subscriptions')->updateOrInsert(
            ['endpoint_hash' => hash('sha256', $d['endpoint'])],
            ['user_id' => auth()->id(), 'endpoint' => $d['endpoint'], 'created_at' => now(), 'updated_at' => now()],
        );
        return response()->json(['ok' => true]);
    }

    public function pushHapus(Request $r)
    {
        $d = $r->validate(['endpoint' => 'required|url|max:1000']);
        \Illuminate\Support\Facades\DB::table('push_subscriptions')->where('endpoint_hash', hash('sha256', $d['endpoint']))->where('user_id', auth()->id())->delete();
        return response()->json(['ok' => true]);
    }
}
