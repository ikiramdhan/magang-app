<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index(Request $r)
    {
        $ids = auth()->user()->visibleInterns()->pluck('users.id');
        $queue = Task::with('assignee')->whereIn('assigned_to', $ids)->where('status', 'review')->orderBy('submitted_at')->get();
        $current = $queue->firstWhere('id', (int) $r->task) ?? $queue->first();
        return view('panel.review', ['queue' => $queue, 'task' => $current?->load('files', 'creator')]);
    }

    public function decide(Request $r, Task $task)
    {
        $me = auth()->user();
        abort_unless($me->canSee($task->assignee) && $task->status === 'review', 403);
        $d = $r->validate(['decision' => 'required|in:terima,revisi', 'review_comment' => 'nullable|max:1000']);
        if ($d['decision'] === 'revisi' && blank($d['review_comment'] ?? null)) {
            return back()->withErrors(['review_comment' => 'Tulis alasan revisi.']);
        }
        $task->update([
            'status' => $d['decision'] === 'terima' ? 'selesai' : 'revisi',
            'review_comment' => $d['review_comment'] ?? null, 'reviewed_by' => $me->id, 'reviewed_at' => now(),
            'revisions' => $d['decision'] === 'revisi' ? $task->revisions + 1 : $task->revisions,
        ]);
        $acc = $d['decision'] === 'terima';
        \App\Support\Notify::to($task->assignee,
            $acc ? 'Tugas selesai' : 'Tugas perlu revisi',
            $acc ? $task->title.' sudah diterima mentor.'.(filled($d['review_comment'] ?? null) ? ' Catatan: '.$d['review_comment'] : '') : $task->title.': '.$d['review_comment'],
            '/magang/tugas/'.$task->id);
        return redirect('/panel/review')->with('ok', $d['decision'] === 'terima' ? 'Tugas diterima.' : 'Revisi dikirim ke anak magang.');
    }
}
