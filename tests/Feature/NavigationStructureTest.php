<?php

namespace Tests\Feature;

use App\Enums\OrganizationPlan;
use App\Models\Meeting;
use App\Models\Organization;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreatesTenants;
use Tests\TestCase;

/**
 * ナビ・画面切り替えタブの構成(役職・部署はメンバー管理のタブに、
 * 会議まわりの画面は共通タブに集約)を確認する。
 */
class NavigationStructureTest extends TestCase
{
    use CreatesTenants, RefreshDatabase;

    public function test_positions_and_departments_are_reached_from_member_management_tabs(): void
    {
        [, $user] = $this->createTenant();

        $response = $this->actingAs($user)->get(route('positions.index'));

        $response->assertOk()
            ->assertDontSee('役職管理')
            ->assertDontSee('部署管理')
            ->assertSee(route('departments.index'), false)
            ->assertSee('aria-current="page"', false);

        $this->actingAs($user)->get(route('members.index'))
            ->assertOk()
            ->assertSee(route('positions.index'), false)
            ->assertSee(route('departments.index'), false);
    }

    public function test_observer_sees_no_member_management_tabs(): void
    {
        [, , $observer] = $this->createTenant();

        $this->actingAs($observer)->get(route('members.index'))
            ->assertOk()
            ->assertSee('メンバー一覧')
            ->assertDontSee(route('positions.index'), false);
    }

    public function test_meeting_pages_share_the_same_tabs_for_general_users(): void
    {
        [$organization, $user] = $this->createTenant();
        $meeting = Meeting::factory()->for($organization, 'organization')->create();

        foreach (['meetings.show', 'meetings.agenda', 'meetings.edit', 'meetings.invitation.edit'] as $routeName) {
            $this->actingAs($user)->get(route($routeName, $meeting))
                ->assertOk()
                ->assertSee(route('meetings.index'), false)
                ->assertSee(route('meetings.agenda', $meeting), false)
                ->assertSee(route('meetings.edit', $meeting), false)
                ->assertSee(route('meetings.invitation.edit', $meeting), false);
        }
    }

    public function test_observer_sees_no_meeting_editing_tabs(): void
    {
        [$organization, , $observer] = $this->createTenant();
        $meeting = Meeting::factory()->for($organization, 'organization')->create();

        $this->actingAs($observer)->get(route('meetings.show', $meeting))
            ->assertOk()
            ->assertSee(route('meetings.index'), false)
            ->assertDontSee(route('meetings.agenda', $meeting), false)
            ->assertDontSee(route('meetings.edit', $meeting), false);
    }

    public function test_minutes_tab_is_only_shown_with_plus_access(): void
    {
        $organization = Organization::factory()->expiredTrial()->create(['plan' => OrganizationPlan::Standard]);
        $user = User::factory()->for($organization)->create();
        $meeting = Meeting::factory()->for($organization, 'organization')->create();

        // 次第の閲覧(meetings.show)は未契約でも開ける
        $this->actingAs($user)->get(route('meetings.show', $meeting))
            ->assertOk()
            ->assertDontSee(route('meetings.minutes.edit', $meeting), false);

        [$trialOrganization, $trialUser] = $this->createTenant();
        $trialMeeting = Meeting::factory()->for($trialOrganization, 'organization')->create();

        $this->actingAs($trialUser)->get(route('meetings.show', $trialMeeting))
            ->assertOk()
            ->assertSee(route('meetings.minutes.edit', $trialMeeting), false);
    }

    public function test_meeting_list_rows_keep_agenda_edit_visible_and_group_other_actions_in_a_menu(): void
    {
        [$organization, $general] = $this->createTenant();
        $meeting = Meeting::factory()->for($organization, 'organization')->create(['name' => '定例会議']);

        $this->actingAs($general)->get(route('meetings.index'))
            ->assertOk()
            ->assertSee(route('meetings.agenda', $meeting), false)
            ->assertSee('x-data="rowMenu"', false)
            ->assertSeeInOrder([
                route('meetings.edit', $meeting),
                route('meetings.invitation.edit', $meeting),
                route('meetings.export', $meeting),
                "open-modal', 'delete-meeting-{$meeting->id}'",
            ], false)
            ->assertSee(route('meetings.destroy', $meeting), false);
    }

    public function test_observer_meeting_list_has_no_row_actions(): void
    {
        [$organization, , $observer] = $this->createTenant();
        $meeting = Meeting::factory()->for($organization, 'organization')->create();

        $this->actingAs($observer)->get(route('meetings.index'))
            ->assertOk()
            ->assertSee(route('meetings.show', $meeting), false)
            ->assertDontSee('x-data="rowMenu"', false)
            // meetings.destroyはmeetings.showと同じURL(メソッド違い)のため、
            // 削除確認モーダルのIDで判定する
            ->assertDontSee('delete-meeting-'.$meeting->id, false);
    }
}
