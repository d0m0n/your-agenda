<?php

namespace App\Services;

/**
 * ClaudeMinutesGeneratorの生成結果。truncatedは、出力上限に達して本文が
 * 途中で切れている(後半の議題が抜けている可能性がある)ことを表す。
 */
final readonly class GeneratedMinutes
{
    public function __construct(
        public string $body,
        public bool $truncated = false,
    ) {}
}
