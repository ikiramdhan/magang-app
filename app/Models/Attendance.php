<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Attendance extends Model
{
    public const STATUS = ['hadir' => 'Hadir', 'terlambat' => 'Terlambat', 'izin' => 'Izin', 'sakit' => 'Sakit', 'alpa' => 'Alpa'];

    protected $fillable = ['user_id', 'date', 'status', 'check_in_at', 'check_out_at', 'in_lat', 'in_lng', 'in_distance', 'in_accuracy',
        'in_selfie', 'out_lat', 'out_lng', 'out_distance', 'out_selfie', 'note', 'mentor_note', 'signed'];

    protected function casts(): array
    {
        return ['date' => 'date', 'check_in_at' => 'datetime', 'check_out_at' => 'datetime', 'signed' => 'boolean'];
    }

    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function statusLabel(): string { return self::STATUS[$this->status] ?? $this->status; }
}
