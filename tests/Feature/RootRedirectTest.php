<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreatesTenants;
use Tests\TestCase;

/**
 * トップ(/)はページを持たず、ログイン状態に応じて振り分けるだけ。
 * LPは/lpで別途公開している(CLAUDE.md「ランディングページ」参照)。
 * Laravel標準のExampleTest(/が200を返す前提)を置き換えたもの。
 */
class RootRedirectTest extends TestCase
{
    use CreatesTenants, RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/')->assertRedirect(route('login'));
    }

    public function test_organization_user_is_redirected_to_dashboard(): void
    {
        [, $general] = $this->createTenant();

        $this->actingAs($general)->get('/')->assertRedirect(route('dashboard'));
    }

    public function test_super_admin_is_redirected_to_admin_panel(): void
    {
        $admin = User::factory()->create([
            'organization_id' => null,
            'role' => UserRole::SuperAdmin,
        ]);

        $this->actingAs($admin)->get('/')->assertRedirect(route('admin.dashboard'));
    }

    public function test_landing_page_is_publicly_available(): void
    {
        $this->get(route('lp'))->assertOk();
    }
}
