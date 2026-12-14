<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\File;
use Tests\TestCase;

/**
 * 画面の配色はブランドトークン(ink/paper/brass/leather)に統一している
 * (CLAUDE.md「デザイン方針」)。Breezeの標準部品をコピーした際などに
 * Tailwind標準のgray-*系が再び混入すると、ダークモードで色が浮く不具合に
 * つながるため、ビューに残っていないことを機械的に確認する。
 */
class BrandColorTokensTest extends TestCase
{
    public function test_views_do_not_use_tailwind_gray_palette(): void
    {
        $offenders = [];

        foreach (File::allFiles(resource_path('views')) as $file) {
            // メール・ダウンロード用HTMLはTailwindのビルド対象外(独自のインラインCSS)
            if (preg_match('#/(emails|exports)/#', $file->getPathname())) {
                continue;
            }

            foreach (file($file->getPathname()) as $number => $line) {
                if (preg_match('/(?<![\w-])(?:[a-z0-9-]+:)*[a-z]+(?:-[a-z]+)*-gray-\d+/', $line, $match)) {
                    $offenders[] = $file->getRelativePathname().':'.($number + 1).' '.$match[0];
                }
            }
        }

        $this->assertSame([], $offenders, "gray-*ではなくブランドトークン(ink/paper)を使ってください:\n".implode("\n", $offenders));
    }
}
