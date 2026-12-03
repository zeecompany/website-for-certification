<?php

namespace App\Http\Controllers;

use App\Mail\ContactMessageMail;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class PageController extends Controller
{
    public function about(): View
    {
        return view('public.about');
    }

    public function pricing(): View
    {
        return view('public.pricing');
    }

    public function contact(): View
    {
        return view('public.contact');
    }

    /**
     * Contact form: delivers the message to the platform support inbox
     * (real mail — configured via SMTP; the `log` mailer writes it to
     * storage/logs/laravel.log during development).
     */
    public function contactSubmit(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190'],
            'subject' => ['required', 'string', 'max:160'],
            'message' => ['required', 'string', 'max:5000'],
        ], [], [
            'name' => 'name', 'email' => 'email', 'subject' => 'subject', 'message' => 'message',
        ]);

        Mail::to($this->supportEmail())->send(new ContactMessageMail(
            $data['name'],
            $data['email'],
            "Subject: {$data['subject']}\n\n{$data['message']}",
        ));

        return back()->with('success', 'Thank you — your message has been sent. We typically reply within one business day.');
    }

    private function supportEmail(): string
    {
        return (string) setting('support_email', config('wazifiq.support_email'));
    }
}