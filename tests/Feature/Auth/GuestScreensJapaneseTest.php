<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * ログイン前後の認証まわりの画面・メールが日本語で表示されること。
 * Breeze標準のビューは英語の文言を __() で包んでいるだけで、日本語訳
 * (lang/ja.json)が無いと英語のまま表示されていた。
 */
class GuestScreensJapaneseTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        app()->setLocale('ja');
    }

    public function test_password_reset_screens_are_in_japanese(): void
    {
        $this->get(route('password.request'))
            ->assertOk()
            ->assertSee('<title>パスワードの再設定 | ', false)
            ->assertSee('再設定用のリンクを送る')
            ->assertDontSee('Forgot your password');

        $this->get(route('password.reset', ['token' => 'token', 'email' => 'a@example.com']))
            ->assertOk()
            ->assertSee('新しいパスワードの設定')
            ->assertDontSee('Reset Password');
    }

    public function test_register_screen_explains_the_free_trial_and_password_rule(): void
    {
        $this->get(route('register'))
            ->assertOk()
            ->assertSee(config('billing.trial_days').'日間、すべての機能を無料でお試しいただけます。')
            ->assertSee('8文字以上で入力してください。');
    }

    public function test_login_screen_links_to_registration_with_the_trial_length(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('<title>ログイン | ', false)
            ->assertSee(config('billing.trial_days').'日間無料ではじめる')
            ->assertSee(route('register'), false);
    }

    public function test_password_reset_email_is_in_japanese(): void
    {
        $user = User::factory()->create();
        $mail = (new ResetPassword('token'))->toMail($user);

        $this->assertSame('パスワード再設定のご案内', $mail->subject);
        $this->assertSame('パスワードを再設定する', $mail->actionText);
        $this->assertStringContainsString('パスワード再設定のご依頼を受け付けました', implode("\n", $mail->introLines));
        $this->assertStringNotContainsString('If you did not request', $mail->render());
    }
}
