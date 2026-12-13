<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use App\Mail\DailyBriefing;
use App\Models\User;
use Illuminate\Support\Facades\Mail;

#[Signature('app:send-daily-briefings')]
#[Description('Send users their daily task briefing')]
class SendDailyBriefings extends Command
{
    public function handle(): int
    {
        $today = today();
        $yesterday = today()->subDay();

        User::query()->chunkById(100, function ($users) use ($today, $yesterday): void {
            foreach ($users as $user) {
                $tasksDueToday = $user->tasks()
                    ->where('status', '!=', 'done')
                    ->whereDate('due_date', $today)
                    ->orderBy('priority')
                    ->get();

                $overdueTasks = $user->tasks()
                    ->overdue()
                    ->orderBy('due_date')
                    ->get();

                $completedYesterday = $user->tasks()
                    ->where('status', 'done')
                    ->whereBetween('completed_at', [
                        $yesterday->copy()->startOfDay(),
                        $yesterday->copy()->endOfDay(),
                    ])
                    ->orderBy('completed_at')
                    ->get();

                Mail::to($user)->send(new DailyBriefing(
                    $user,
                    $tasksDueToday,
                    $overdueTasks,
                    $completedYesterday,
                ));
            }
        });

        $this->info('Daily briefings sent.');

        return self::SUCCESS;
    }
}
