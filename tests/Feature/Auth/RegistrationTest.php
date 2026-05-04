<?php

namespace Tests\Feature\Auth;

use App\Mail\OtpCodeMail;
use App\Models\EmailOtp;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_can_be_rendered(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
    }

    public function test_new_users_can_register_and_receive_otp_flow(): void
    {
        Mail::fake();

        $response = $this->post('/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $this->assertGuest();
        $response->assertRedirect(route('otp.notice', ['email' => 'test@example.com']));

        $response->assertSessionHas('otp_email', 'test@example.com');
        $response->assertSessionHas('pending_registration', function (array $pending): bool {
            return ($pending['name'] ?? null) === 'Test User'
                && ($pending['email'] ?? null) === 'test@example.com'
                && isset($pending['password'])
                && Hash::check('password', $pending['password']);
        });

        $this->assertDatabaseHas('email_otps', [
            'email' => 'test@example.com',
        ]);

        $otp = EmailOtp::where('email', 'test@example.com')->first();
        $this->assertNotNull($otp);
        $this->assertTrue($otp->expires_at->isFuture());

        Mail::assertSent(OtpCodeMail::class, function (OtpCodeMail $mail): bool {
            return $mail->hasTo('test@example.com');
        });
    }
}
