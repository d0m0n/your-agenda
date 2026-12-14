<?php

namespace App\Services;

use App\Models\Material;
use App\Models\Meeting;
use App\Models\Organization;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\View;
use ZipArchive;

class MeetingArchiveExportService
{
    /**
     * Zip内で資料置き場(materials)のファイルを置くフォルダ名。
     * 解凍ツールによっては日本語のフォルダ名が文字化けするため英数字にしている。
     */
    private const MATERIALS_DIR = 'materials';

    /**
     * 会議ごとの eager load 対象。次第項目から議案ファイル(site)と
     * 資料置き場の資料(material)の両方へリンクできるため、両方読み込む
     * (以前はmaterialを読み込んでおらず、リンクした資料がZipから漏れていた)。
     */
    private const MEETING_RELATIONS = [
        'topLevelAgendaItems.member.position',
        'topLevelAgendaItems.site',
        'topLevelAgendaItems.material',
        'topLevelAgendaItems.children.member.position',
        'topLevelAgendaItems.children.site',
        'topLevelAgendaItems.children.material',
    ];

    /**
     * Build a zip containing every meeting's agenda (as HTML) plus a copy
     * of each linked Zip議案's files, so the export is fully self-contained.
     * 組織の資料置き場(materials)は、次第からリンクされているかどうかに
     * 関わらず全件をZip直下の materials/ に同梱する(解約時のデータ持ち出し
     * 手段を兼ねるため、資料だけ取り残されることがないようにする)。
     * 各会議の agenda.html からは ../materials/ 配下を相対リンクで参照する。
     *
     * @return string Absolute path to the generated zip (caller must clean it up).
     */
    public function export(Organization $organization): string
    {
        $zipPath = tempnam(sys_get_temp_dir(), 'meetings-export-').'.zip';

        $zip = new ZipArchive;
        $zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE);

        $meetings = $organization->meetings()->with(self::MEETING_RELATIONS)->get();

        $usedFolders = [];

        foreach ($meetings as $meeting) {
            // フォルダ名を開催日時順にソートしやすいYYYYMMDDhhmm形式にする
            // (Zipを展開したときに元のスラッグ名より一目で分かるように)。
            // held_atが未定(null)の会議は日時の代わりに会議IDを使う。
            // 同一分に複数の会議がある稀なケースでは会議IDを付けて衝突を防ぐ
            // (衝突したままだとZip内で同名のagenda.htmlが上書きされてしまうため)。
            $folder = $meeting->held_at?->format('YmdHi') ?? (string) $meeting->id;

            if (isset($usedFolders[$folder])) {
                $folder .= '-'.$meeting->id;
            }
            $usedFolders[$folder] = true;

            $this->addMeetingContents($zip, $meeting, $folder.'/', '../');
        }

        foreach ($organization->materials()->get() as $material) {
            $this->addMaterialFile($zip, $material, '');
        }

        if ($zip->numFiles === 0) {
            // libzip drops the archive entirely on close() if it has zero
            // entries, so an org with no meetings would produce no file at all.
            $zip->addFromString('README.txt', "会議データはまだ登録されていません。\n");
        }

        $zip->close();

        return $zipPath;
    }

    /**
     * 会議単体の次第(HTML)+紐づくZip議案一式+リンクされた資料をダウンロードする。
     * export()と中身の構成は同じだが、会議1件分だけをZip直下に展開する
     * (組織一括ダウンロードのような会議IDフォルダは作らない)。資料置き場の
     * 資料は、この会議の次第からリンクされているものだけを同梱する。
     *
     * @return string Absolute path to the generated zip (caller must clean it up).
     */
    public function exportMeeting(Meeting $meeting): string
    {
        $meeting->loadMissing(self::MEETING_RELATIONS);

        $zipPath = tempnam(sys_get_temp_dir(), 'meeting-export-').'.zip';

        $zip = new ZipArchive;
        $zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE);

        $this->addMeetingContents($zip, $meeting, '', '');

        foreach ($this->linkedMaterials($meeting) as $material) {
            $this->addMaterialFile($zip, $material, '');
        }

        $zip->close();

        return $zipPath;
    }

    /**
     * Zip内での資料ファイルのパス(materials/{id}_{元のファイル名})。
     * 同名ファイルが複数あっても衝突しないよう資料IDを前置する。
     */
    public static function materialArchivePath(Material $material): string
    {
        // 元のファイル名はアップロード時の任意文字列のため、パス区切り・
        // 制御文字を除去してZip内でディレクトリを掘られないようにする
        $name = preg_replace('/[\x00-\x1F\x7F\/\\\\:*?"<>|]/u', '_', basename(str_replace('\\', '/', $material->original_filename)));

        if ($name === '' || $name === '.' || $name === '..') {
            $name = 'file';
        }

        return self::MATERIALS_DIR.'/'.$material->id.'_'.$name;
    }

    /**
     * @param  string  $materialsHrefPrefix  agenda.html から materials/ への相対パスの前置
     *                                       (一括DLは会議フォルダの1つ上にあるため '../')
     */
    private function addMeetingContents(ZipArchive $zip, Meeting $meeting, string $basePath, string $materialsHrefPrefix): void
    {
        $html = View::make('exports.agenda', [
            'meeting' => $meeting,
            'materialsHrefPrefix' => $materialsHrefPrefix,
        ])->render();
        $zip->addFromString($basePath.'agenda.html', $html);

        foreach ($meeting->topLevelAgendaItems as $item) {
            if ($item->site) {
                $this->addSiteDirectory($zip, $item->site->uuid, $basePath.'sites/'.$item->site->uuid);
            }

            foreach ($item->children as $child) {
                if ($child->site) {
                    $this->addSiteDirectory($zip, $child->site->uuid, $basePath.'sites/'.$child->site->uuid);
                }
            }
        }
    }

    /**
     * @return Collection<int, Material>
     */
    private function linkedMaterials(Meeting $meeting): Collection
    {
        return $meeting->topLevelAgendaItems
            ->flatMap(fn ($item) => collect([$item])->concat($item->children))
            ->pluck('material')
            ->filter()
            ->unique('id')
            ->values();
    }

    private function addMaterialFile(ZipArchive $zip, Material $material, string $basePath): void
    {
        $disk = Storage::disk('local');

        if (! $disk->exists($material->file_path)) {
            return;
        }

        $zip->addFile($disk->path($material->file_path), $basePath.self::materialArchivePath($material));
    }

    private function addSiteDirectory(ZipArchive $zip, string $uuid, string $zipBasePath): void
    {
        $sourceDir = storage_path('app/public/sites/'.$uuid);

        if (! is_dir($sourceDir)) {
            return;
        }

        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($sourceDir, \FilesystemIterator::SKIP_DOTS)
        );

        foreach ($iterator as $file) {
            if ($file->isDir() || $file->getFilename() === '.htaccess') {
                continue;
            }

            $relativePath = substr($file->getPathname(), strlen($sourceDir) + 1);
            $zip->addFile($file->getPathname(), $zipBasePath.'/'.$relativePath);
        }
    }
}
