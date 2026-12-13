<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class TasksOverdueReminder extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public User $user,
        public $tasks
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '⚠️ عندك مهام متأخرة!',
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.tasks-overdue',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}