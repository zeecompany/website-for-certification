<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class WelcomeMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public User $user)
    {
    }

    public function envelope(): Envelope
    {
        $site = setting('site_name', config('app.name', 'Wazifiq'));

        return new Envelope(subject: 'Welcome to '.$site);
    }

    public function content(): Content
    {
        return new Content(view: 'emails.welcome');
    }
}