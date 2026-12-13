<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

/**
 * Email transaksional memakai template Pabalu: logo tertanam, bahasa Indonesia, ada versi teks biasa.
 */
class EmailTemplateTest extends TestCase
{
    use RefreshDatabase;

    public function test_verification_email_uses_pabalu_template(): void
    {
        config(['mail.default' => 'array']);
        $user = User::factory()->unverified()->create(['name' => 'Budi Santoso', 'email' => 'budi@pabalu.test']);

        $user->notify(new VerifyEmail);

        $message = Mail::mailer('array')->getSymfonyTransport()->messages()->first()->getOriginalMessage();
        $html = $message->getHtmlBody();

        $this->assertSame('Verifikasi email akun Pabalu Anda', $message->getSubject());
        $this->assertCount(1, $message->getAttachments(), 'Logo Pabalu ditanam di email.');
        $this->assertStringContainsString('cid:', $html);
        $this->assertStringContainsString('Halo, Budi Santoso!', $html);
        $this->assertStringContainsString('Tombol tidak bisa diklik?', $html);
        $this->assertStringContainsString('/email/verifikasi/' . $user->id . '/', $html);
        $this->assertStringNotContainsString("If you're having trouble", $html);
        $this->assertStringContainsString('Verifikasi Email:', $message->getTextBody());
    }
}
