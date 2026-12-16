<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = ['name', 'email', 'password', 'role', 'phone', 'school', 'avatar', 'start_date', 'end_date', 'is_active'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'start_date' => 'date',
            'end_date' => 'date',
            'is_active' => 'boolean',
        ];
    }

    public function isAdmin(): bool { return $this->role === 'admin'; }
    public function isMentor(): bool { return in_array($this->role, ['mentor', 'admin'], true); }
    public function isMagang(): bool { return $this->role === 'magang'; }

    public function mentors(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'mentor_intern', 'intern_id', 'mentor_id');
    }

    public function interns(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'mentor_intern', 'mentor_id', 'intern_id');
    }

    public function tasks(): HasMany { return $this->hasMany(Task::class, 'assigned_to'); }
    public function attendances(): HasMany { return $this->hasMany(Attendance::class); }

    /** Anak magang yang boleh dilihat user ini: admin semua, mentor hanya miliknya. */
    public function visibleInterns(): Builder
    {
        $q = User::query()->where('role', 'magang')->where('is_active', true);
        if (! $this->isAdmin()) {
            $q->whereIn('id', $this->interns()->select('users.id'));
        }
        return $q->orderBy('name');
    }

    public function canSee(User $intern): bool
    {
        return $this->isAdmin() || $this->interns()->where('users.id', $intern->id)->exists();
    }

    public function initials(): string
    {
        return collect(explode(' ', $this->name))->take(2)->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('');
    }

    public function avatarUrl(): ?string
    {
        return $this->avatar ? asset('storage/'.$this->avatar) : null;
    }

    /** Hari ke-N dari total hari periode magang. */
    public function periodProgress(): ?array
    {
        if (! $this->start_date || ! $this->end_date) return null;
        $total = $this->start_date->diffInDays($this->end_date) + 1;
        $day = max(0, min($total, $this->start_date->diffInDays(today(), false) + 1));
        $work = \App\Support\Config::workDays() ?: [1, 2, 3, 4, 5];
        $kerja = 0;
        for ($t = max(today()->addDay(), $this->start_date->copy()); $t->lte($this->end_date); $t->addDay()) {
            if (in_array($t->dayOfWeekIso, $work)) $kerja++;
        }
        $state = today()->lt($this->start_date) ? 'belum' : (today()->gt($this->end_date) ? 'selesai' : 'jalan');
        return ['day' => $day, 'total' => $total, 'left' => max(0, $total - $day), 'kerja' => $kerja, 'state' => $state,
            'mulai' => (int) today()->diffInDays($this->start_date, false)];
    }
}
