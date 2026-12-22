<?php

namespace Tests\Unit;

use Anthropic\Client;
use Anthropic\RequestOptions;
use App\Services\ClaudeMinutesGenerator;
use GuzzleHttp\Client as GuzzleClient;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/**
 * APIの応答(終了理由)の解釈だけを検証する。HTTP層を差し替えているため、
 * 実際のClaude APIは呼ばない。
 */
class ClaudeMinutesGeneratorTest extends TestCase
{
    #[DataProvider('stopReasons')]
    public function test_truncation_is_detected_from_the_stop_reason(string $stopReason, bool $truncated): void
    {
        $transporter = new GuzzleClient(['handler' => HandlerStack::create(new MockHandler([
            new Response(200, ['Content-Type' => 'application/json'], json_encode([
                'id' => 'msg_test',
                'type' => 'message',
                'role' => 'assistant',
                'model' => 'claude-haiku-4-5',
                'content' => [['type' => 'text', 'text' => '【開会宣言】', 'citations' => null]],
                'stop_reason' => $stopReason,
                'stop_sequence' => null,
                'usage' => ['input_tokens' => 1, 'output_tokens' => 1],
            ])),
        ]))]);

        $client = new Client(apiKey: 'test-key', requestOptions: RequestOptions::with(transporter: $transporter));

        $minutes = (new ClaudeMinutesGenerator($client))->generate('文字起こし', []);

        $this->assertSame('【開会宣言】', $minutes->body);
        $this->assertSame($truncated, $minutes->truncated);
    }

    public static function stopReasons(): array
    {
        return [
            '最後まで生成' => ['end_turn', false],
            '出力上限に到達' => ['max_tokens', true],
            'コンテキスト上限に到達' => ['model_context_window_exceeded', true],
        ];
    }
}
