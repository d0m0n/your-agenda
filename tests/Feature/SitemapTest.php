<?php

namespace Tests\Feature;

use Tests\TestCase;

/**
 * short_open_tagが有効なサーバーでは、Bladeに直接書いたXML宣言がPHPの
 * 開始タグと解釈されて500エラーになるため、XMLとして読めることを確認する。
 */
class SitemapTest extends TestCase
{
    public function test_sitemap_is_valid_xml_and_lists_the_landing_page(): void
    {
        $response = $this->get('/sitemap.xml')->assertOk();

        $this->assertStringStartsWith('text/xml', $response->headers->get('Content-Type'));
        $this->assertStringStartsWith('<'.'?xml version="1.0" encoding="UTF-8"?'.'>', $response->getContent());

        $xml = simplexml_load_string($response->getContent());

        $this->assertNotFalse($xml);
        $this->assertSame(url('/lp'), (string) $xml->url->loc);
    }
}
