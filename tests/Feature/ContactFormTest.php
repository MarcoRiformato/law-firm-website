<?php

namespace Tests\Feature;

use App\Mail\SendMail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ContactFormTest extends TestCase
{
    use RefreshDatabase;

    private function payload(array $override = []): array
    {
        return array_merge([
            'name' => 'Mario',
            'surname' => 'Rossi',
            'email' => 'mario.rossi@example.com',
            'phone' => '',
            'message' => 'Vorrei un appuntamento.',
            'privacy' => true,
            'website' => '',
        ], $override);
    }

    public function test_valid_request_sends_mail_to_configured_recipient(): void
    {
        Mail::fake();
        config(['mail.contact_recipient' => 'studio@example.test']);

        $this->from('/contatti')->post('/send-email', $this->payload())
            ->assertRedirect('/contatti')
            ->assertSessionHas('success');

        Mail::assertSent(SendMail::class, fn ($mail) => $mail->hasTo('studio@example.test'));
    }

    public function test_privacy_must_be_accepted_and_fields_required(): void
    {
        Mail::fake();

        $this->from('/contatti')->post('/send-email', $this->payload(['privacy' => false, 'name' => '', 'email' => 'not-an-email']))
            ->assertSessionHasErrors(['privacy', 'name', 'email']);

        Mail::assertNothingSent();
    }

    public function test_honeypot_blocks_bots_silently(): void
    {
        Mail::fake();

        $this->from('/contatti')->post('/send-email', $this->payload(['website' => 'http://spam.example']))
            ->assertSessionHas('success');

        Mail::assertNothingSent();
    }

    public function test_legal_pages_are_reachable(): void
    {
        $this->get('/privacy-policy')->assertOk();
        $this->get('/cookie-policy')->assertOk();
    }
}
