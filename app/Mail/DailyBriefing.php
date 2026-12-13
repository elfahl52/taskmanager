<?php

namespace App\Mail;

use App\Models\Task;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class DailyBriefing extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * @param Collection<int, Task> $tasksDueToday
     * @param Collection<int, Task> $overdueTasks
     * @param Collection<int, Task> $completedYesterday
     */
    public function __construct(
        public User $user,
        public Collection $tasksDueToday,
        public Collection $overdueTasks,
        public Collection $completedYesterday,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'ملخص مهامك اليومي',
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.daily-briefing',
        );
    }

}
