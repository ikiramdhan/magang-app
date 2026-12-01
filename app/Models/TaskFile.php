<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TaskFile extends Model
{
    protected $fillable = ['task_id', 'kind', 'path', 'name', 'mime'];

    public function url(): string { return asset('storage/'.$this->path); }
    public function isImage(): bool { return str_starts_with((string) $this->mime, 'image/'); }
}
