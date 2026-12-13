<?php

namespace Tests\Feature;

use App\Mail\DailyBriefing;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class DailyBriefingTest extends TestCase
{
    use RefreshDatabase;

    public function test_command_sends_daily_due_overdue_and_yesterday_completion_summary(): void
    {
        $this->travelTo(now()->setDate(2026, 12, 13)->setTime(12, 0));
        Mail::fake();
        $user = User::factory()->create();

        $dueToday = Task::factory()->for($user)->create([
            'title' => 'Due today',
            'status' => 'pending',
            'due_date' => '2026-12-13',
        ]);
        $overdue = Task::factory()->for($user)->create([
            'title' => 'Overdue task',
            'status' => 'in_progress',
            'due_date' => '2026-12-11',
        ]);
        $completedYesterday = Task::factory()
            ->for($user)
            ->completed('2026-12-12 15:00:00')
            ->create(['title' => 'Finished yesterday']);
        Task::factory()
            ->for($user)
            ->completed('2026-12-11 15:00:00')
            ->create(['title' => 'Finished earlier']);

        $this->artisan('app:send-daily-briefings')->assertSuccessful();

        Mail::assertSent(DailyBriefing::class, function (DailyBriefing $mail) use ($user, $dueToday, $overdue, $completedYesterday): bool {
            $mail->assertHasSubject('ملخص مهامك اليومي');
            $mail->assertSeeInText('Due today');
            $mail->assertSeeInText('Overdue task');
            $mail->assertSeeInText('Finished yesterday');
            $mail->assertDontSeeInText('Finished earlier');

            return $mail->hasTo($user->email)
                && $mail->tasksDueToday->modelKeys() === [$dueToday->id]
                && $mail->overdueTasks->modelKeys() === [$overdue->id]
                && $mail->completedYesterday->modelKeys() === [$completedYesterday->id];
        });
    }
}
