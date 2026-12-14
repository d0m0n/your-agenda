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

    /**
     * 文字色と背景のコントラストがWCAG AA(4.5:1)を下回る組み合わせを禁止する。
     * ライトの背景はpaper-50/100/200、ダークの背景はink-700/800/900が基本のため、
     * それぞれで基準を満たさない文字色をビューから排除しておく。
     * (ライト: ink-300は約2.8:1。ダーク: leather-300は約4.1〜4.5:1、
     * ink-400〜600は約3.4:1以下、paper-100の半透明40/50%は約3.7〜4.9:1)
     */
    public function test_views_do_not_use_low_contrast_text_colors(): void
    {
        $patterns = [
            'ライト: text-ink-300' => '/(?<![\w:\/-])(?:(?!dark:)[a-z-]+:)*text-ink-300(?![\w\/-])/',
            'ダーク: text-leather-300' => '/dark:(?:[a-z-]+:)*text-leather-300(?![\w\/-])/',
            // ink-700〜900は明るい真鍮色ボタン上の文字(dark:bg-brass-400)で使うため対象外
            'ダーク: text-ink-400〜600' => '/dark:(?:[a-z-]+:)*text-ink-[4-6]00(?![\w\/-])/',
            'ダーク: text-paper-100/40・50' => '/dark:(?:[a-z-]+:)*text-paper-100\/[45]0(?![\w-])/',
        ];

        $offenders = [];

        foreach (File::allFiles(resource_path('views')) as $file) {
            if (preg_match('#/(emails|exports)/#', $file->getPathname())) {
                continue;
            }

            foreach (file($file->getPathname()) as $number => $line) {
                foreach ($patterns as $label => $pattern) {
                    if (preg_match($pattern, $line)) {
                        $offenders[] = $file->getRelativePathname().':'.($number + 1).' '.$label;
                    }
                }
            }
        }

        $this->assertSame([], $offenders, "読みにくい文字色が使われています:\n".implode("\n", $offenders));
    }
}
