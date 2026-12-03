<?php

namespace App\Mail;

use App\Models\JobApplication;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ApplicationStatusUpdatedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public JobApplication $application)
    {
    }

    public function envelope(): Envelope
    {
        $status = ucfirst(str_replace('_', ' ', $this->application->status));

        return new Envelope(subject: "Application update: {$status} — ".$this->application->jobPosting->title);
    }

    public function content(): Content
    {
        return new Content(view: 'emails.application-status');
    }
}