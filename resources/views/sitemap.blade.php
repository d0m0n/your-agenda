{{-- XML宣言は分割して書く。そのまま書くと、short_open_tagが有効なサーバー(本番)で
     PHPの開始タグと解釈されて500エラーになる。 --}}{!! '<'.'?xml version="1.0" encoding="UTF-8"?'.'>' !!}

<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    <url>
        <loc>{{ $url }}</loc>
        <changefreq>monthly</changefreq>
        <priority>1.0</priority>
    </url>
</urlset>
