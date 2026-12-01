<?php

namespace Tests\Feature;

use App\Mail\ContactMessage;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class ContactFormTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config(['services.contact.to' => 'owner@example.com']);
        RateLimiter::clear('contact-min:127.0.0.1');
        RateLimiter::clear('contact-day:127.0.0.1');
    }

    private function payload(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Juan Dela Cruz',
            'email' => 'juan@example.com',
            'subject' => 'Project inquiry',
            'message' => 'Hello! I would like to talk about a project.',
            'website' => '',
            '_started' => Crypt::encryptString((string) (now()->timestamp - 30)),
        ], $overrides);
    }

    public function test_valid_message_is_emailed_to_the_owner(): void
    {
        Mail::fake();

        $this->postJson(route('contact.send'), $this->payload())
            ->assertOk()
            ->assertJson(['ok' => true]);

        Mail::assertSent(ContactMessage::class, function (ContactMessage $mail) {
            return $mail->hasTo('owner@example.com')
                && $mail->hasReplyTo('juan@example.com')
                && $mail->senderName === 'Juan Dela Cruz'
                && $mail->body === 'Hello! I would like to talk about a project.';
        });
    }

    public function test_email_contains_sender_details(): void
    {
        $mail = new ContactMessage('Juan Dela Cruz', 'juan@example.com', 'Project inquiry', 'Hello there, this is a test.', '127.0.0.1');

        $mail->assertSeeInHtml('Juan Dela Cruz');
        $mail->assertSeeInHtml('juan@example.com');
        $mail->assertSeeInHtml('Hello there, this is a test.');
        $mail->assertSeeInText('juan@example.com');
        $mail->assertHasSubject('[Portfolio] Project inquiry');
    }

    public function test_required_fields_and_email_format_are_validated(): void
    {
        Mail::fake();

        $this->postJson(route('contact.send'), $this->payload([
            'name' => '',
            'email' => 'not-an-email',
            'subject' => '',
            'message' => 'short',
        ]))->assertStatus(422)->assertJsonValidationErrors(['name', 'email', 'subject', 'message']);

        Mail::assertNothingSent();
    }

    public function test_honeypot_submission_is_silently_dropped(): void
    {
        Mail::fake();

        $this->postJson(route('contact.send'), $this->payload(['website' => 'http://spam.example']))
            ->assertOk();

        Mail::assertNothingSent();
    }

    public function test_instant_submission_is_treated_as_a_bot(): void
    {
        Mail::fake();

        $this->postJson(route('contact.send'), $this->payload([
            '_started' => Crypt::encryptString((string) now()->timestamp),
        ]))->assertOk();

        Mail::assertNothingSent();
    }

    public function test_sending_is_rate_limited(): void
    {
        Mail::fake();

        for ($i = 0; $i < 3; $i++) {
            $this->postJson(route('contact.send'), $this->payload())->assertOk();
        }

        $this->postJson(route('contact.send'), $this->payload())
            ->assertStatus(429)
            ->assertJson(['ok' => false]);
    }

    public function test_mail_failure_returns_an_error(): void
    {
        Mail::shouldReceive('to')->andThrow(new \RuntimeException('SMTP down'));

        $this->postJson(route('contact.send'), $this->payload())
            ->assertStatus(502)
            ->assertJson(['ok' => false]);
    }
}
