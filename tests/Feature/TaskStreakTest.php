<?php

namespace Tests\Feature;

use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskStreakTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_streak_counts_consecutive_completion_days(): void
    {
        $this->travelTo(now()->setDate(2026, 12, 13)->setTime(12, 0));
        $user = User::factory()->create();

        foreach (['2026-12-01', '2026-12-02', '2026-12-03', '2026-12-04', '2026-12-12', '2026-12-13'] as $date) {
            Task::factory()
                ->for($user)
                ->completed($date . ' 10:00:00')
                ->create();
        }

        $stats = $user->streakStats();

        $this->assertSame(2, $stats['current']);
        $this->assertSame(4, $stats['longest']);
        $this->assertSame(1, $stats['completed_today']);
        $this->assertSame('2026-12-13', $stats['last_completed']);
        $this->assertSame(true, $stats['recent_days'][5]['completed']);
        $this->assertSame(true, $stats['recent_days'][6]['completed']);
        $this->assertSame('2026-12-13', $stats['recent_days'][6]['date']);
    }

    public function test_yesterday_completion_keeps_streak_alive_for_today(): void
    {
        $this->travelTo(now()->setDate(2026, 12, 13)->setTime(12, 0));
        $user = User::factory()->create();

        Task::factory()
            ->for($user)
            ->completed('2026-12-12 10:00:00')
            ->create();

        $this->assertSame(1, $user->streakStats()['current']);
    }
}
