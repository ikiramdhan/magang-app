<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index(Request $r)
    {
        $me = auth()->user();
        $ids = $me->visibleInterns()->pluck('users.id');
        $base = Task::whereIn('assigned_to', $ids);
        $counts = (clone $base)->selectRaw('status, count(*) c')->groupBy('status')->pluck('c', 'status');
        $q = (clone $base)->with('assignee')->latest('task_date')->latest('id');
        if ($r->filled('status') && isset(Task::STATUS[$r->status])) $q->where('status', $r->status);
        return view('panel.tasks', [
            'tasks' => $q->paginate(20)->withQueryString(), 'counts' => $counts, 'total' => $counts->sum(),
            'interns' => $me->visibleInterns()->get(), 'filter' => $r->status,
        ]);
    }

    public function store(Request $r)
    {
        $me = auth()->user();
        $d = $r->validate([
            'title' => 'required|max:150', 'description' => 'nullable|max:2000',
            'assigned' => 'required|array|min:1', 'assigned.*' => 'integer',
            'task_date' => 'required|date', 'due_date' => 'nullable|date|after_or_equal:task_date',
            'priority' => 'required|in:rendah,sedang,tinggi', 'files.*' => 'file|max:10240',
        ]);
        $allowed = $me->visibleInterns()->pluck('users.id')->all();
        foreach (array_intersect($d['assigned'], $allowed) as $uid) {
            $t = Task::create([
                'title' => $d['title'], 'description' => $d['description'] ?? null, 'assigned_to' => $uid, 'created_by' => $me->id,
                'source' => 'mentor', 'priority' => $d['priority'], 'status' => 'belum', 'task_date' => $d['task_date'], 'due_date' => $d['due_date'] ?? null,
            ]);
            foreach ($r->file('files', []) as $f) {
                $sv = \App\Support\Img::save($f, 'tugas/'.$t->id, 'public');
                $t->files()->create(['kind' => 'lampiran', 'path' => $sv['path'], 'name' => $f->getClientOriginalName(), 'mime' => $sv['mime']]);
            }
        }
        return back()->with('ok', 'Tugas dibagikan.');
    }

    public function destroy(Task $task)
    {
        abort_unless(auth()->user()->canSee($task->assignee), 403);
        $task->delete();
        return back()->with('ok', 'Tugas dihapus.');
    }
}
