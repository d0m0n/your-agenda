<?php

namespace Tests\Feature;

use Illuminate\Contracts\Debug\ExceptionHandler;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreatesTenants;
use Tests\TestCase;

/**
 * 領収書・請求書メールの送付先。Stripe顧客の新規作成時はログイン用メール
 * アドレス(Cashierの stripeEmail())を使い、その後の変更は利用者がStripeの
 * カスタマーポータルで行う。基本設定画面には入力欄を置かず、設定保存時にも
 * Stripe側のメールアドレスを上書きしない(ポータルで変えた値が戻ってしまうため)。
 * Stripe APIへの実際の同期は実APIを呼ぶため自動テスト化していない
 * (BillingTest.php等と同じ方針)。
 */
class OrganizationBillingEmailTest extends TestCase
{
    use CreatesTenants, RefreshDatabase;

    public function test_settings_screen_no_longer_has_a_billing_email_field(): void
    {
        [, $general] = $this->createTenant();

        $this->actingAs($general)->get(route('settings.edit'))
            ->assertOk()
            ->assertDontSee('name="billing_email"', false)
            ->assertDontSee('請求先メールアドレス');
    }

    public function test_privacy_policy_no_longer_lists_billing_email(): void
    {
        $this->get('/legal/privacy')
            ->assertOk()
            ->assertSee('組織情報: 組織名、Googleカレンダーの設定情報等')
            ->assertDontSee('請求先メールアドレス');
    }

    public function test_billing_email_submitted_to_settings_is_ignored(): void
    {
        [$organization, $general] = $this->createTenant();

        $this->actingAs($general)->put(route('settings.update'), [
            'name' => $organization->name,
            'billing_email' => 'billing@example.com',
        ])->assertRedirect(route('settings.edit'));

        $this->assertNull($organization->fresh()->billing_email);
    }

    public function test_stripe_email_is_the_general_users_login_email(): void
    {
        [$organization, $general] = $this->createTenant();

        $this->assertSame($general->email, $organization->stripeEmail());
    }

    public function test_previously_entered_billing_email_is_still_used(): void
    {
        [$organization] = $this->createTenant();
        $organization->forceFill(['billing_email' => 'billing@example.com'])->save();

        $this->assertSame('billing@example.com', $organization->stripeEmail());
    }

    public function test_settings_update_does_not_attempt_to_sync_stripe_when_organization_has_no_stripe_id(): void
    {
        [$organization, $general] = $this->createTenant();
        $this->assertFalse($organization->hasStripeId());

        // stripe_idが無い組織は、Stripe API呼び出しに進まずに正常終了すること
        // (もし進んでしまうとテスト用の無効なAPIキーで例外になり、このテストが失敗する)。
        $this->actingAs($general)->put(route('settings.update'), [
            'name' => '新しい組織名',
        ])->assertRedirect(route('settings.edit'));
    }

    public function test_settings_update_skips_stripe_when_the_name_is_unchanged(): void
    {
        [$organization, $general] = $this->createTenant();
        $organization->forceFill(['stripe_id' => 'cus_test_dummy'])->save();

        // 組織名が変わらなければStripe APIを呼ばない(呼ぶとテスト用の無効な
        // APIキーで例外になりreport()されるだけだが、無駄な通信をしないこと)。
        $this->mock(ExceptionHandler::class)->shouldNotReceive('report');

        $this->actingAs($general)->put(route('settings.update'), [
            'name' => $organization->name,
            'google_calendar_id' => 'cal@example.com',
        ])->assertRedirect(route('settings.edit'));
    }
}
