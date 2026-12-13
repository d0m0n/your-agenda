<?php

namespace Tests\Feature;

use App\Models\AgendaItem;
use App\Models\Material;
use App\Models\Meeting;
use App\Models\Site;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\Concerns\CreatesTenants;
use Tests\TestCase;

/**
 * 次第編集画面(meetings.agenda)での一連の作業が、画面を行き来せずに
 * 続けられることを確認する。
 */
class AgendaEditingFlowTest extends TestCase
{
    use CreatesTenants, RefreshDatabase;

    public function test_deleting_a_meeting_site_returns_to_the_agenda_screen(): void
    {
        [$organization, $user] = $this->createTenant();
        $meeting = Meeting::factory()->for($organization, 'organization')->create();
        $site = Site::factory()->for($organization, 'organization')->create(['meeting_id' => $meeting->id]);

        $this->actingAs($user)
            ->delete(route('sites.destroy', $site))
            ->assertRedirect(route('meetings.agenda', $meeting))
            ->assertSessionHas('status', '議案ファイルを削除しました。');

        $this->assertModelMissing($site);
    }

    public function test_deleting_an_organization_wide_site_still_returns_to_the_site_list(): void
    {
        [$organization, $user] = $this->createTenant();
        $site = Site::factory()->for($organization, 'organization')->create(['meeting_id' => null]);

        $this->actingAs($user)
            ->delete(route('sites.destroy', $site))
            ->assertRedirect(route('sites.index'));
    }

    public function test_delete_confirmation_warns_how_many_agenda_items_link_to_the_site(): void
    {
        [$organization, $user] = $this->createTenant();
        $meeting = Meeting::factory()->for($organization, 'organization')->create();
        $site = Site::factory()->for($organization, 'organization')->create(['meeting_id' => $meeting->id]);
        $meeting->agendaItems()->create(['title' => '議題A', 'order' => 1, 'site_id' => $site->id]);
        $meeting->agendaItems()->create(['title' => '議題B', 'order' => 2, 'site_id' => $site->id]);

        $this->actingAs($user)
            ->get(route('meetings.agenda', $meeting))
            ->assertOk()
            ->assertSee('次第の2件の項目からリンクされています');
    }

    public function test_upload_can_link_the_new_site_to_an_agenda_item_directly(): void
    {
        [$organization, $user] = $this->createTenant();
        $meeting = Meeting::factory()->for($organization, 'organization')->create();
        $material = Material::factory()->for($organization, 'organization')->create();
        $item = $meeting->agendaItems()->create(['title' => '予算の件', 'order' => 1, 'material_id' => $material->id]);

        $this->actingAs($user)
            ->post(route('meetings.sites.store', $meeting), [
                'title' => '予算案',
                'zip_file' => UploadedFile::fake()->create('budget.pdf', 10, 'application/pdf'),
                'agenda_item_id' => $item->id,
            ])
            ->assertRedirect(route('meetings.agenda', $meeting))
            ->assertSessionHas('highlightAgendaItem', $item->id);

        $site = $meeting->sites()->where('title', '予算案')->firstOrFail();
        $item->refresh();
        $this->assertSame($site->id, $item->site_id);
        $this->assertNull($item->material_id);
    }

    public function test_upload_rejects_an_agenda_item_from_another_meeting(): void
    {
        [$organization, $user] = $this->createTenant();
        $meeting = Meeting::factory()->for($organization, 'organization')->create();
        $otherMeeting = Meeting::factory()->for($organization, 'organization')->create();
        $otherItem = $otherMeeting->agendaItems()->create(['title' => '別会議の議題', 'order' => 1]);

        $this->actingAs($user)
            ->post(route('meetings.sites.store', $meeting), [
                'title' => '議案',
                'zip_file' => UploadedFile::fake()->create('a.pdf', 10, 'application/pdf'),
                'agenda_item_id' => $otherItem->id,
            ])
            ->assertSessionHasErrors('agenda_item_id');

        $this->assertNull($otherItem->fresh()->site_id);
        $this->assertDatabaseMissing('sites', ['title' => '議案']);
    }

    public function test_upload_rejects_an_agenda_item_from_another_organization(): void
    {
        [$organizationA, $userA] = $this->createTenant();
        [$organizationB] = $this->createTenant();
        $meetingA = Meeting::factory()->for($organizationA, 'organization')->create();
        $meetingB = Meeting::factory()->for($organizationB, 'organization')->create();
        $itemB = $meetingB->agendaItems()->create(['title' => '他組織の議題', 'order' => 1]);

        $this->actingAs($userA)
            ->post(route('meetings.sites.store', $meetingA), [
                'zip_file' => UploadedFile::fake()->create('a.pdf', 10, 'application/pdf'),
                'agenda_item_id' => $itemB->id,
            ])
            ->assertSessionHasErrors('agenda_item_id');

        $this->assertNull(AgendaItem::find($itemB->id)->site_id);
    }

    public function test_title_defaults_to_the_file_name_when_left_blank(): void
    {
        [$organization, $user] = $this->createTenant();
        $meeting = Meeting::factory()->for($organization, 'organization')->create();

        $this->actingAs($user)
            ->post(route('meetings.sites.store', $meeting), [
                'title' => '',
                'zip_file' => UploadedFile::fake()->create('第1号議案 事業計画.pdf', 10, 'application/pdf'),
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('meetings.agenda', $meeting));

        $this->assertDatabaseHas('sites', ['meeting_id' => $meeting->id, 'title' => '第1号議案 事業計画']);
    }

    public function test_adding_an_agenda_item_keeps_the_add_form_ready_for_the_next_one(): void
    {
        [$organization, $user] = $this->createTenant();
        $meeting = Meeting::factory()->for($organization, 'organization')->create();

        $response = $this->actingAs($user)
            ->post(route('agenda-items.store', $meeting), ['title' => '開会']);

        $item = $meeting->agendaItems()->firstOrFail();
        $response->assertSessionHas('highlightAgendaItem', $item->id)
            ->assertSessionHas('continueAdding', 'top');

        $this->actingAs($user)
            ->post(route('agenda-items.store', $meeting), ['title' => '子項目', 'parent_id' => $item->id])
            ->assertSessionHas('continueAdding', 'child:'.$item->id);
    }

    public function test_reordering_highlights_the_moved_item(): void
    {
        [$organization, $user] = $this->createTenant();
        $meeting = Meeting::factory()->for($organization, 'organization')->create();
        $first = $meeting->agendaItems()->create(['title' => '一', 'order' => 1]);
        $second = $meeting->agendaItems()->create(['title' => '二', 'order' => 2]);

        $this->actingAs($user)
            ->post(route('agenda-items.move-up', [$meeting, $second]))
            ->assertRedirect(route('meetings.agenda', $meeting))
            ->assertSessionHas('highlightAgendaItem', $second->id);

        $this->assertSame(1, $second->fresh()->order);
        $this->assertSame(2, $first->fresh()->order);

        $this->actingAs($user)
            ->withSession(['highlightAgendaItem' => $second->id])
            ->get(route('meetings.agenda', $meeting))
            ->assertSee('id="agenda-item-'.$second->id.'"', false)
            ->assertSee('data-agenda-highlight', false);
    }
}
