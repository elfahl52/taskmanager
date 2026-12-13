<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke()
{
    $tasks = auth()->user()->tasks();

    return view('dashboard', [
        'total'        => (clone $tasks)->count(),
        'pending'      => (clone $tasks)->status('pending')->count(),
        'inProgress'   => (clone $tasks)->status('in_progress')->count(),
        'done'         => (clone $tasks)->status('done')->count(),
        'overdue'      => (clone $tasks)->overdue()->count(),
        'streak'       => auth()->user()->streakStats(),
        'upcoming'     => (clone $tasks)
            ->where('status', '!=', 'done')
            ->whereNotNull('due_date')
            ->orderByRaw("CASE priority WHEN 'high' THEN 1 WHEN 'medium' THEN 2 ELSE 3 END")
            ->orderBy('due_date')
            ->take(5)
            ->get(),
    ]);
}
}
