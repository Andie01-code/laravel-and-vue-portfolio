<?php

namespace Tests\Feature;

use App\Mail\PortfolioContactMessage;
use Illuminate\Support\Facades\Mail;
use Symfony\Component\Mailer\Exception\TransportException;
use Tests\TestCase;

class ContactFormTest extends TestCase
{
    public function test_valid_contact_submission_sends_a_message_to_the_configured_recipient(): void
    {
        Mail::fake();
        config([
            'mail.default' => 'smtp',
            'mail.contact_to' => 'owner@example.com',
        ]);

        $response = $this->postJson('/contact', [
            'name' => 'Alex Example',
            'email' => 'alex@example.com',
            'message' => 'I would like to discuss a project with you.',
        ]);

        $response->assertOk()->assertJson([
            'message' => 'Thanks, your message has been sent.',
        ]);

        Mail::assertSent(PortfolioContactMessage::class, function (PortfolioContactMessage $mail): bool {
            return $mail->hasTo('owner@example.com')
                && $mail->senderName === 'Alex Example'
                && $mail->senderEmail === 'alex@example.com';
        });
    }

    public function test_invalid_contact_submission_is_rejected_without_sending_mail(): void
    {
        Mail::fake();
        config([
            'mail.default' => 'smtp',
            'mail.contact_to' => 'owner@example.com',
        ]);

        $response = $this->postJson('/contact', [
            'name' => '',
            'email' => 'not-an-email',
            'message' => 'short',
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['name', 'email', 'message']);

        Mail::assertNothingSent();
    }

    public function test_contact_submission_reports_unconfigured_email_delivery(): void
    {
        config([
            'mail.default' => 'log',
            'mail.contact_to' => 'owner@example.com',
        ]);

        $response = $this->postJson('/contact', [
            'name' => 'Alex Example',
            'email' => 'alex@example.com',
            'message' => 'I would like to discuss a project with you.',
        ]);

        $response->assertServiceUnavailable()->assertJson([
            'message' => 'Email delivery is not configured yet. Please contact me on WhatsApp.',
        ]);
    }

    public function test_smtp_failure_returns_a_safe_fallback_message(): void
    {
        config([
            'mail.default' => 'smtp',
            'mail.contact_to' => 'owner@example.com',
        ]);
        Mail::shouldReceive('to')
            ->once()
            ->with('owner@example.com')
            ->andThrow(new TransportException('SMTP credentials rejected'));

        $response = $this->postJson('/contact', [
            'name' => 'Alex Example',
            'email' => 'alex@example.com',
            'message' => 'I would like to discuss a project with you.',
        ]);

        $response->assertServiceUnavailable()
            ->assertJson([
                'message' => 'Email delivery is temporarily unavailable. Please contact me on WhatsApp instead.',
            ])
            ->assertDontSee('SMTP credentials rejected');
    }
}
