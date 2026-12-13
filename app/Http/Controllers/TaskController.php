<?php

namespace App\Http\Controllers;

use App\Http\Requests\TaskRequest;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class TaskController extends Controller
{
    public function index()
    {
        Gate::authorize('viewAny', Task::class);

        $tasks = auth()->user()
            ->tasks()
            ->status(request('status'))
            ->priority(request('priority'))
            ->search(request('q'))
            ->orderByRaw("CASE priority WHEN 'high' THEN 1 WHEN 'medium' THEN 2 ELSE 3 END")
            ->orderBy('due_date')
            ->paginate(10)
            ->withQueryString();

        return view('tasks.index', compact('tasks'));
    }

    public function create()
    {
        Gate::authorize('create', Task::class);
        return view('tasks.form', ['task' => new Task]);
    }

    public function store(TaskRequest $request)
    {
        Gate::authorize('create', Task::class);

        $task = auth()->user()->tasks()->create($request->validated());

        if ($task->status === 'done') {
            $task->update(['completed_at' => now()]);
        }

        return redirect()->route('tasks.index')->with('success', 'Added Successfully');
    }

    public function edit(Task $task)
    {
        Gate::authorize('update', $task);
        return view('tasks.form', compact('task'));
    }

    public function update(TaskRequest $request, Task $task)
    {
        Gate::authorize('update', $task);

        $data = $request->validated();
        $data['completed_at'] = $data['status'] === 'done' 
            ? ($task->completed_at ?? now()) 
            : null;
        
        $task->update($data);

        return redirect()->route('tasks.index')->with('success', 'Edit Successfully');
    }

    public function destroy(Task $task)
    {
        Gate::authorize('delete', $task);
        $task->delete();
        return back()->with('success', 'Deleted Successfully');
    }

    public function toggle(Task $task)
    {
        Gate::authorize('update', $task);

        $done = $task->status === 'done';
        $task->update([
            'status' => $done ? 'pending' : 'done',
            'completed_at' => $done ? null : now(),
        ]);

        return back();
    }

    public function export()
    {
        Gate::authorize('viewAny', Task::class);

        $tasks = auth()->user()->tasks()->orderBy('due_date')->get();

        return response()->streamDownload(function () use ($tasks) {
            $out = fopen('php://output', 'w');
            
            // BOM لدعم اللغة العربية في Excel
            fwrite($out, "\xEF\xBB\xBF");
            
            // ✅ تصحيح: ترتيب الـ fputcsv صحيح
            fputcsv($out, ['العنوان', 'الحالة', 'الأولوية', 'تاريخ الاستحقاق']);

            foreach ($tasks as $t) {
                $title = preg_match('/^[\x00-\x20]*[=+\-@]/', $t->title) === 1
                    ? "'" . $t->title
                    : $t->title;

                fputcsv($out, [
                    $title,
                    Task::STATUSES[$t->status],
                    Task::PRIORITIES[$t->priority],
                    optional($t->due_date)->format('Y-m-d'),
                ]);
            }

            fclose($out);
        }, 'tasks-' . now()->format('Ymd') . '.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}