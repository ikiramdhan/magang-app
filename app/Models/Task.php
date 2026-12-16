<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Task extends Model
{
    public const STATUS = [
        'belum' => 'Belum dikerjakan',
        'dikerjakan' => 'Dikerjakan',
        'review' => 'Menunggu review',
        'revisi' => 'Revisi',
        'selesai' => 'Selesai',
    ];

    protected $fillable = ['title', 'description', 'assigned_to', 'created_by', 'source', 'priority', 'status', 'task_date', 'due_date',
        'intern_note', 'review_comment', 'reviewed_by', 'submitted_at', 'reviewed_at', 'revisions'];

    protected function casts(): array
    {
        return ['task_date' => 'date', 'due_date' => 'date', 'submitted_at' => 'datetime', 'reviewed_at' => 'datetime'];
    }

    public function assignee(): BelongsTo { return $this->belongsTo(User::class, 'assigned_to'); }
    public function creator(): BelongsTo { return $this->belongsTo(User::class, 'created_by'); }
    public function files(): HasMany { return $this->hasMany(TaskFile::class); }

    public function statusLabel(): string { return self::STATUS[$this->status] ?? $this->status; }
}
