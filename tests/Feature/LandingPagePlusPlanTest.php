<?php

namespace Tests\Feature;

use Tests\TestCase;

/**
 * LP・特商法表記・利用規約に、スタンダードとプラスの両プランの料金が
 * 載っていることを確認する。料金はconfig('billing.*')から生成している
 * ため、金額を変えた場合も表示が追従することをあわせて確かめる。
 */
class LandingPagePlusPlanTest extends TestCase
{
    public function test_lp_shows_both_plans_with_prices(): void
    {
        $response = $this->get('/lp');

        $response->assertOk();
        $response->assertSeeInOrder(['スタンダード', '600', 'プラス', '1,200']);
        $response->assertSee('AIが議事録の下書きを作成');
        $response->assertSee('会議が終わったら、議事録はAIにおまかせ');
        $response->assertSee('プラスの機能も含めてすべてお使いいただけます');
        $response->assertSee('スタンダードとプラスの違いは?');
    }

    public function test_lp_prices_follow_billing_config(): void
    {
        config(['billing.monthly_price_yen' => 700, 'billing.plus_price_yen' => 1500]);

        $this->get('/lp')
            ->assertOk()
            ->assertSee('700')
            ->assertSee('1,500');
    }

    public function test_lp_structured_data_lists_both_offers(): void
    {
        $html = $this->get('/lp')->getContent();

        preg_match('#<script type="application/ld\+json">(.*?)</script>#s', $html, $matches);
        $data = json_decode(trim($matches[1] ?? ''), true);

        $this->assertIsArray($data);
        $this->assertSame('https://schema.org', $data['@context']);
        $this->assertSame(
            [['スタンダード', '600'], ['プラス', '1200']],
            array_map(fn (array $offer) => [$offer['name'], $offer['price']], $data['offers']),
        );
    }

    public function test_legal_pages_show_plus_plan_price(): void
    {
        $this->get('/legal/tokushoho')
            ->assertOk()
            ->assertSee('スタンダードプラン: 月額600円(税込)', false)
            ->assertSee('プラスプラン', false)
            ->assertSee('月額1,200円(税込)', false);

        $this->get('/legal/terms')
            ->assertOk()
            ->assertSee('スタンダードプランが月額600円(税込)', false)
            ->assertSee('プラスプランが月額1,200円(税込)', false);
    }
}
