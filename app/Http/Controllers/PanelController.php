<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Task;
use App\Models\User;

class PanelController extends Controller
{
    public function dashboard()
    {
        $me = auth()->user();
        $interns = $me->visibleInterns()->get();
        $ids = $interns->pluck('id');
        $att = Attendance::whereIn('user_id', $ids)->whereDate('date', today())->get()->keyBy('user_id');
        $tasks = Task::whereIn('assigned_to', $ids)->whereDate('task_date', today())->get();
        $perUser = $tasks->groupBy('assigned_to');

        $rows = $interns->map(fn ($i) => [
            'u' => $i, 'att' => $att[$i->id] ?? null,
            'done' => ($perUser[$i->id] ?? collect())->where('status', 'selesai')->count(),
            'total' => ($perUser[$i->id] ?? collect())->count(),
        ]);

        $queue = Task::with('assignee')->whereIn('assigned_to', $ids)->where('status', 'review')->orderBy('submitted_at')->limit(5)->get();
        $attention = $rows->filter(fn ($r) => ! $r['att'] && now()->format('H:i') > (\App\Support\Config::get('late_after') ?: '09:00'))->map(fn ($r) => $r['u']->name.' belum absen');
        $attention = $attention->merge(
            Task::with('assignee')->whereIn('assigned_to', $ids)->where('status', 'revisi')->get()->map(fn ($t) => $t->assignee->name.': "'.$t->title.'" menunggu revisi')
        );

        return view('panel.dashboard', [
            'rows' => $rows, 'queue' => $queue, 'attention' => $attention->take(6),
            'stat' => [
                'total' => $interns->count(),
                'hadir' => $att->whereIn('status', ['hadir', 'terlambat'])->count(),
                'terlambat' => $att->where('status', 'terlambat')->count(),
                'izin' => $att->whereIn('status', ['izin', 'sakit'])->count(),
                'belum' => $interns->count() - $att->count(),
                'review' => Task::whereIn('assigned_to', $ids)->where('status', 'review')->count(),
                'tugas' => $tasks->count(), 'selesai' => $tasks->where('status', 'selesai')->count(),
            ],
        ]);
    }
}
