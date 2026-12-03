<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;
use App\Mail\AkunBaru;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class InternController extends Controller
{
    public function index(Request $r)
    {
        $q = auth()->user()->visibleInterns()->with('mentors');
        if ($r->filled('q')) {
            $s = '%'.$r->q.'%';
            $q->where(fn ($w) => $w->where('name', 'like', $s)->orWhere('email', 'like', $s)->orWhere('school', 'like', $s));
        }
        $interns = $q->get();
        $stat = Task::whereIn('assigned_to', $interns->pluck('id'))->selectRaw('assigned_to, count(*) total, sum(status="selesai") done')->groupBy('assigned_to')->get()->keyBy('assigned_to');
        return view('panel.interns', ['interns' => $interns, 'stat' => $stat]);
    }

    public function show(User $user)
    {
        abort_unless($user->isMagang() && auth()->user()->canSee($user), 403);
        return view('panel.intern_show', [
            'u' => $user->load('mentors'), 'p' => $user->periodProgress(),
            'atts' => Attendance::where('user_id', $user->id)->latest('date')->limit(14)->get(),
            'tasks' => Task::where('assigned_to', $user->id)->latest('task_date')->limit(15)->get(),
        ]);
    }

    /* ---- Kelola akun (admin) ---- */

    public function accounts()
    {
        return view('panel.accounts', ['users' => User::orderByRaw("FIELD(role,'admin','mentor','magang')")->orderBy('name')->get()]);
    }

    public function form(?User $user = null)
    {
        return view('panel.account_form', [
            'u' => $user ?? new User(['role' => 'magang', 'is_active' => true]),
            'mentors' => User::whereIn('role', ['mentor', 'admin'])->orderBy('name')->get(),
            'picked' => $user?->mentors()->pluck('users.id')->all() ?? [],
        ]);
    }

    public function save(Request $r, ?User $user = null)
    {
        $d = $r->validate([
            'name' => 'required|max:100',
            'email' => ['required', 'email', Rule::unique('users')->ignore($user?->id)],
            'password' => ['nullable', 'min:8'],
            'role' => 'required|in:admin,mentor,magang',
            'phone' => 'nullable|max:30', 'school' => 'nullable|max:150',
            'start_date' => 'nullable|date', 'end_date' => 'nullable|date|after_or_equal:start_date',
            'mentor_ids' => 'nullable|array|max:2', 'mentor_ids.*' => 'integer|exists:users,id',
        ], ['mentor_ids.max' => 'Satu anak magang maksimal dua mentor.']);

        $d['is_active'] = $r->boolean('is_active', true);
        if (blank($d['password'] ?? null)) unset($d['password']);
        $baru = ! $user?->exists;
        if ($baru) $d['password'] = Str::random(40);
        $user = $baru ? User::create($d) : tap($user)->update($d);
        $user->mentors()->sync($d['role'] === 'magang' ? ($d['mentor_ids'] ?? []) : []);
        if ($baru) {
            return redirect('/panel/akun')->with($this->undang($user) ? 'ok' : 'warn',
                $this->undang_pesan ?? '');
        }
        return redirect('/panel/akun')->with('ok', 'Akun disimpan.');
    }

    public function invite(User $user)
    {
        return back()->with($this->undang($user) ? 'ok' : 'warn', $this->undang_pesan);
    }

    private ?string $undang_pesan = null;

    /** Kirim email berisi link buat password. Gagal kirim tidak membatalkan akun. */
    private function undang(User $user): bool
    {
        try {
            $token = Password::broker()->createToken($user);
            $link = url('/atur-password/'.$token).'?email='.urlencode($user->email);
            Mail::to($user->email)->send(new AkunBaru($user, $link, (int) round(config('auth.passwords.users.expire') / 1440)));
            $this->undang_pesan = 'Akun disimpan. Undangan dikirim ke '.$user->email.'.';
            return true;
        } catch (\Throwable $e) {
            report($e);
            $this->undang_pesan = 'Akun disimpan, tapi email gagal terkirim. Cek pengaturan email lalu klik Kirim undangan.';
            return false;
        }
    }
}
