<?php

namespace Tests\Feature;

use App\Models\AgendaItem;
use App\Models\Material;
use App\Models\Meeting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\Concerns\CreatesTenants;
use Tests\TestCase;
use ZipArchive;

/**
 * 次第の一括/個別ダウンロードに、次第からリンクした資料置き場の資料
 * (materials)も含まれること。一括ダウンロードは解約時のデータ持ち出し
 * 手段を兼ねるため、次第にリンクしていない資料も含めて全件を同梱する。
 */
class MeetingArchiveMaterialsExportTest extends TestCase
{
    use CreatesTenants, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');
    }

    public function test_single_meeting_export_includes_materials_linked_from_agenda_items(): void
    {
        [$organization, $general] = $this->createTenant();
        $meeting = Meeting::factory()->for($organization, 'organization')->create();

        $linked = $this->material($organization, '事業計画書.pdf', 'PDF-LINKED');
        $childLinked = $this->material($organization, 'budget.xlsx', 'XLSX-CHILD');
        $unlinked = $this->material($organization, 'unrelated.pdf', 'PDF-UNLINKED');

        $parent = AgendaItem::create(['meeting_id' => $meeting->id, 'order' => 1, 'title' => '協議事項', 'material_id' => $linked->id]);
        AgendaItem::create(['meeting_id' => $meeting->id, 'parent_id' => $parent->id, 'order' => 1, 'title' => '予算', 'material_id' => $childLinked->id]);

        $entries = $this->zipEntries($this->actingAs($general)->get(route('meetings.export', $meeting)));

        $this->assertSame('PDF-LINKED', $entries["materials/{$linked->id}_事業計画書.pdf"] ?? null);
        $this->assertSame('XLSX-CHILD', $entries["materials/{$childLinked->id}_budget.xlsx"] ?? null);
        $this->assertArrayNotHasKey("materials/{$unlinked->id}_unrelated.pdf", $entries);

        $html = $entries['agenda.html'];
        $this->assertStringContainsString('href="materials/'.$linked->id.'_'.rawurlencode('事業計画書.pdf').'"', $html);
        $this->assertStringContainsString('href="materials/'.$childLinked->id.'_budget.xlsx"', $html);
    }

    public function test_bulk_export_includes_every_material_and_links_them_from_meeting_folders(): void
    {
        [$organization, $general] = $this->createTenant();
        $meeting = Meeting::factory()->for($organization, 'organization')->create(['held_at' => '2026-08-22 19:00:00']);

        $linked = $this->material($organization, 'linked.pdf', 'PDF-LINKED');
        $unlinked = $this->material($organization, 'unlinked.pdf', 'PDF-UNLINKED');

        AgendaItem::create(['meeting_id' => $meeting->id, 'order' => 1, 'title' => '報告', 'material_id' => $linked->id]);

        $entries = $this->zipEntries($this->actingAs($general)->get(route('settings.export')));

        $this->assertSame('PDF-LINKED', $entries["materials/{$linked->id}_linked.pdf"] ?? null);
        $this->assertSame('PDF-UNLINKED', $entries["materials/{$unlinked->id}_unlinked.pdf"] ?? null);
        $this->assertStringContainsString(
            'href="../materials/'.$linked->id.'_linked.pdf"',
            $entries['202608221900/agenda.html']
        );
    }

    public function test_bulk_export_does_not_include_other_organizations_materials(): void
    {
        [$organization, $general] = $this->createTenant();
        [$otherOrganization] = $this->createTenant();

        $own = $this->material($organization, 'own.pdf', 'OWN');
        $other = $this->material($otherOrganization, 'other.pdf', 'OTHER');

        $entries = $this->zipEntries($this->actingAs($general)->get(route('settings.export')));

        $this->assertArrayHasKey("materials/{$own->id}_own.pdf", $entries);
        $this->assertArrayNotHasKey("materials/{$other->id}_other.pdf", $entries);
        $this->assertNotContains('OTHER', $entries);
    }

    public function test_bulk_export_of_an_organization_with_only_materials_is_not_empty(): void
    {
        [$organization, $general] = $this->createTenant();
        $material = $this->material($organization, 'only.pdf', 'ONLY');

        $entries = $this->zipEntries($this->actingAs($general)->get(route('settings.export')));

        $this->assertSame('ONLY', $entries["materials/{$material->id}_only.pdf"] ?? null);
    }

    public function test_material_filenames_cannot_escape_the_materials_folder(): void
    {
        [$organization, $general] = $this->createTenant();
        $material = $this->material($organization, '../../evil.pdf', 'EVIL');

        $entries = $this->zipEntries($this->actingAs($general)->get(route('settings.export')));

        $this->assertSame('EVIL', $entries["materials/{$material->id}_evil.pdf"] ?? null);
        foreach (array_keys($entries) as $name) {
            $this->assertStringNotContainsString('..', $name);
        }
    }

    private function material($organization, string $filename, string $contents): Material
    {
        $material = Material::factory()->for($organization, 'organization')->create([
            'original_filename' => $filename,
            'user_id' => $organization->users()->first()->id,
        ]);
        Storage::disk('local')->put($material->file_path, $contents);

        return $material;
    }

    /**
     * @return array<string, string>
     */
    private function zipEntries($response): array
    {
        $response->assertOk();

        $zip = new ZipArchive;
        $zip->open($response->getFile()->getPathname());

        $entries = [];
        for ($i = 0; $i < $zip->numFiles; $i++) {
            $entries[$zip->getNameIndex($i)] = $zip->getFromIndex($i);
        }
        $zip->close();

        return $entries;
    }
}
