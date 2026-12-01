<?php

namespace App\Http\Controllers;

use App\Models\SitePage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Mail\Message;
use Illuminate\Support\Facades\Mail;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

class ContactController extends Controller
{
    public function __invoke(Request $request): RedirectResponse
    {
        $enquiry = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:254'],
            'phone' => ['nullable', 'string', 'max:40'],
            'organisation' => ['nullable', 'string', 'max:150'],
            'subject' => ['required', 'string', 'max:150'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        $body = implode("\n", [
            'Name: '.$enquiry['name'],
            'Email: '.$enquiry['email'],
            'Phone: '.($enquiry['phone'] ?? ''),
            'Role / organisation: '.($enquiry['organisation'] ?? ''),
            'Subject: '.$enquiry['subject'],
            '',
            $enquiry['message'],
        ]);

        $contactAddress = (SitePage::query()->firstWhere('slug', 'contact') ?? new SitePage)->contactAddress();

        try {
            Mail::raw($body, function (Message $message) use ($enquiry, $contactAddress): void {
                $message->to($contactAddress)
                    ->replyTo($enquiry['email'])
                    ->subject('VALYNK website enquiry');
            });
        } catch (TransportExceptionInterface $exception) {
            report($exception);

            return redirect()->to(route('contact').'#message-form')
                ->withInput()
                ->withErrors(['delivery' => 'Your message could not be sent. Please try again or email us directly.']);
        }

        return redirect()->to(route('contact').'#message-form')
            ->with('contact_status', 'Thank you. Your message has been submitted.');
    }
}
