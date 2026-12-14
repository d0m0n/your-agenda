<?php

namespace Tests\Feature;

use App\Models\Meeting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreatesTenants;
use Tests\TestCase;

/**
 * 次第画面のWi-Fi情報は、会議当日にスマホから接続しやすいようタップで
 * コピーできる。値はJS文字列としてエスケープして埋め込むこと。
 */
class MeetingWifiCopyTest extends TestCase
{
    use CreatesTenants, RefreshDatabase;

    public function test_agenda_screen_offers_copy_buttons_for_wifi_details(): void
    {
        [$organization, , $observer] = $this->createTenant();
        $meeting = Meeting::factory()->for($organization, 'organization')->create([
            'wifi_ssid' => 'Guest-WiFi',
            'wifi_password' => "pa'ss\"word",
        ]);

        $this->actingAs($observer)->get(route('meetings.show', $meeting))
            ->assertOk()
            ->assertSee('Wi-Fi SSID をコピー')
            ->assertSee('Wi-Fi パスワード をコピー')
            ->assertSee("copyText('Guest-WiFi')", false)
            // 引用符を含むパスワードでも属性やJSが壊れないこと
            ->assertDontSee("copyText('pa'ss", false);
    }

    public function test_no_copy_buttons_when_wifi_is_not_set(): void
    {
        [$organization, $general] = $this->createTenant();
        $meeting = Meeting::factory()->for($organization, 'organization')->create([
            'wifi_ssid' => null,
            'wifi_password' => null,
        ]);

        $this->actingAs($general)->get(route('meetings.show', $meeting))
            ->assertOk()
            ->assertDontSee('Wi-Fi SSID をコピー');
    }
}
