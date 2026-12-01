<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Mail;
use Symfony\Component\Mailer\Exception\TransportException;
use Tests\TestCase;

class ContactControllerTest extends TestCase
{
    public function test_a_valid_enquiry_is_sent_to_the_contact_inbox(): void
    {
        config(['mail.contact_address' => 'support@example.com']);
        $transport = Mail::mailer('array')->getSymfonyTransport();

        $response = $this->post(route('contact.send'), [
            'name' => 'Jane Example',
            'email' => 'jane@example.com',
            'subject' => 'Partnerships',
            'message' => 'I would like to discuss a partnership.',
        ]);

        $response->assertRedirect(route('contact').'#message-form')
            ->assertSessionHas('contact_status');
        $this->assertCount(1, $transport->messages());
        $message = $transport->messages()->sole()->getOriginalMessage();
        $this->assertSame('support@example.com', $message->getTo()[0]->getAddress());
        $this->assertSame('jane@example.com', $message->getReplyTo()[0]->getAddress());
        $this->assertStringContainsString('Subject: Partnerships', $message->getTextBody());
        $this->assertStringContainsString('I would like to discuss a partnership.', $message->getTextBody());
    }

    public function test_an_invalid_enquiry_returns_field_errors_without_sending_mail(): void
    {
        $transport = Mail::mailer('array')->getSymfonyTransport();

        $response = $this->from(route('contact'))->post(route('contact.send'), ['email' => 'invalid']);

        $response->assertRedirect(route('contact'))
            ->assertSessionHasErrors(['name', 'email', 'subject', 'message']);
        $this->assertCount(0, $transport->messages());
    }

    public function test_a_mail_transport_failure_retains_the_enquiry_and_reports_an_error(): void
    {
        Mail::shouldReceive('raw')->once()->andThrow(new TransportException('Unavailable'));

        $response = $this->post(route('contact.send'), [
            'name' => 'Jane Example',
            'email' => 'jane@example.com',
            'subject' => 'Partnerships',
            'message' => 'Can we work together?',
        ]);

        $response->assertRedirect(route('contact').'#message-form')
            ->assertSessionHasErrors('delivery')
            ->assertSessionHasInput('message', 'Can we work together?')
            ->assertSessionMissing('contact_status');
    }
}
