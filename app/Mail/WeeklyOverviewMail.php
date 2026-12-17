<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Collection;

class WeeklyOverviewMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public User $user,
        public Collection $done,
        public Collection $upcoming,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Je weekoverzicht');
    }

    public function content(): Content
    {
        return new Content(view: 'emails.weekly-overview');
    }
}
