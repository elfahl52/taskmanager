<?php

namespace App\Console\Commands;

use App\Mail\TasksDueReminder;
use App\Mail\TasksOverdueReminder;
use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

#[Signature('app:send-task-reminders')]
#[Description('إرسال تذكيرات للمستخدمين اللي عندهم مهام متأخرة أو مستحقة قريبًا')]
class SendTaskReminders extends Command
{
    public function handle(): int
    {
        // 1. إرسال تذكيرات للمهام المتأخرة
        User::whereHas('tasks', fn ($q) => $q->overdue())
            ->each(function ($user) {
                $tasks = $user->tasks()->overdue()->orderBy('due_date')->get();
                
                Mail::to($user)->send(new TasksOverdueReminder($user, $tasks));
                
                $this->info("تم إرسال تذكير متأخر إلى {$user->email} ({$tasks->count()} مهمة)");
            });

        // 2. إرسال تذكيرات للمهام المستحقة قريبًا
        User::whereHas('tasks', fn ($q) => $q->dueSoon())
            ->each(function ($user) {
                $tasks = $user->tasks()->dueSoon()->orderBy('due_date')->get();
                
                Mail::to($user)->send(new TasksDueReminder($user, $tasks));
                
                $this->info("تم إرسال تذكير قريب إلى {$user->email} ({$tasks->count()} مهمة)");
            });

        return self::SUCCESS;
    }
}