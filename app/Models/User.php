<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Carbon\CarbonImmutable;

#[Fillable([
    'name',
    'email',
    'password',
])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class);
    }

    /**
     * @return array{current:int, longest:int, completed_today:int, last_completed:?string, recent_days:array<int, array{date:string, completed:bool, today:bool}>}
     */
    public function streakStats(): array
    {
        $completionDates = $this->tasks()
            ->where('status', 'done')
            ->whereNotNull('completed_at')
            ->pluck('completed_at')
            ->map(fn ($completedAt) => CarbonImmutable::parse($completedAt)->toDateString())
            ->unique()
            ->sort()
            ->values();

        $today = CarbonImmutable::today();
        $todayString = $today->toDateString();

        $current = 0;
        $cursor = $completionDates->contains($todayString)
            ? $today
            : $today->subDay();

        while ($completionDates->contains($cursor->toDateString())) {
            $current++;
            $cursor = $cursor->subDay();
        }

        $longest = 0;
        $running = 0;
        $previous = null;

        foreach ($completionDates as $dateString) {
            $date = CarbonImmutable::parse($dateString);

            if ($previous === null || $previous->addDay()->equalTo($date)) {
                $running++;
            } else {
                $running = 1;
            }

            $longest = max($longest, $running);
            $previous = $date;
        }

        $recentDays = [];
        for ($offset = 6; $offset >= 0; $offset--) {
            $date = $today->subDays($offset);
            $dateString = $date->toDateString();

            $recentDays[] = [
                'date' => $dateString,
                'completed' => $completionDates->contains($dateString),
                'today' => $offset === 0,
            ];
        }

        return [
            'current' => $current,
            'longest' => $longest,
            'completed_today' => $this->tasks()
                ->where('status', 'done')
                ->whereDate('completed_at', $todayString)
                ->count(),
            'last_completed' => $completionDates->last(),
            'recent_days' => $recentDays,
        ];
    }

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}