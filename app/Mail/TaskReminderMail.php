<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Collection;

class TaskReminderMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public User $user,
        public Collection $due,
        public Collection $overdue,
    ) {}

    public function envelope(): Envelope
    {
        $count = $this->due->count();

        return new Envelope(
            subject: 'Herinnering: '.$count.($count === 1 ? ' taak' : ' taken').' binnenkort',
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.task-reminder');
    }
}
