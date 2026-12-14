<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        @include('layouts.theme-init')
        @include('layouts._favicon')

        @php
            $ogTitle = config('app.name').' | 議題はあなた次第。会議の準備がもっと楽になる';
            $ogDescription = '会議の日程や資料、メンバーの連絡先がバラバラで困っていませんか。ぜんぶひとつにまとめて、毎月タバコ1箱分の負担で楽になるサービス「あなた(の)次第」。';
            $ogUrl = url('/lp');
            $ogImage = asset('images/lp/hero.jpg');
        @endphp

        <title>{{ $ogTitle }}</title>
        <meta name="description" content="{{ $ogDescription }}">
        <link rel="canonical" href="{{ $ogUrl }}">

        <meta property="og:type" content="website">
        <meta property="og:site_name" content="{{ config('app.name') }}">
        <meta property="og:title" content="{{ $ogTitle }}">
        <meta property="og:description" content="{{ $ogDescription }}">
        <meta property="og:url" content="{{ $ogUrl }}">
        <meta property="og:image" content="{{ $ogImage }}">
        <meta property="og:locale" content="ja_JP">

        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:title" content="{{ $ogTitle }}">
        <meta name="twitter:description" content="{{ $ogDescription }}">
        <meta name="twitter:image" content="{{ $ogImage }}">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Shippori+Mincho:wght@500;600;700;800&family=Zen+Kaku+Gothic+New:wght@400;500;700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <script type="application/ld+json">
            {!! json_encode([
                '@'.'context' => 'https://schema.org',
                '@type' => 'SoftwareApplication',
                'name' => config('app.name'),
                'applicationCategory' => 'BusinessApplication',
                'operatingSystem' => 'Web',
                'url' => $ogUrl,
                'description' => $ogDescription,
                'offers' => collect([
                    ['name' => 'スタンダード', 'price' => config('billing.monthly_price_yen')],
                    ['name' => 'プラス', 'price' => config('billing.plus_price_yen')],
                ])->map(fn (array $plan) => [
                    '@type' => 'Offer',
                    'name' => $plan['name'],
                    'price' => (string) $plan['price'],
                    'priceCurrency' => 'JPY',
                    'priceSpecification' => [
                        '@type' => 'UnitPriceSpecification',
                        'price' => (string) $plan['price'],
                        'priceCurrency' => 'JPY',
                        'billingIncrement' => 1,
                        'unitCode' => 'MON',
                    ],
                ])->all(),
            ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}
        </script>
    </head>
    <body class="font-sans antialiased bg-paper-100 dark:bg-night text-ink-800 dark:text-paper-100">

        {{-- ヘッダー --}}
        <header class="sticky top-0 z-40 bg-paper-100/90 dark:bg-night/90 backdrop-blur border-b border-paper-200 dark:border-ink-700">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
                <a href="{{ url('/lp') }}" class="flex items-center gap-2">
                    <x-brand-mark class="h-7 w-7 text-leather-400 shrink-0" />
                    <span class="font-serif font-semibold text-lg text-ink-800 dark:text-paper-100">あなた(の)次第</span>
                </a>

                <nav class="hidden md:flex items-center gap-8 text-sm font-medium text-ink-600 dark:text-paper-100/70">
                    <a href="#features" class="hover:text-leather-500 dark:hover:text-leather-200 transition-colors">機能</a>
                    <a href="#pricing" class="hover:text-leather-500 dark:hover:text-leather-200 transition-colors">料金</a>
                    <a href="#faq" class="hover:text-leather-500 dark:hover:text-leather-200 transition-colors">よくある質問</a>
                </nav>

                <div class="flex items-center gap-3">
                    <x-theme-toggle />
                    <a href="{{ route('login') }}" class="hidden sm:inline-block text-sm font-medium text-ink-600 dark:text-paper-100/70 hover:text-leather-500 dark:hover:text-leather-200 transition-colors">
                        ログイン
                    </a>
                    <a href="{{ route('register') }}" class="inline-flex items-center px-4 py-2 rounded-md bg-leather-500 hover:bg-leather-600 text-white text-sm font-semibold shadow-sm transition-colors">
                        無料ではじめる
                    </a>
                </div>
            </div>
        </header>

        {{-- ヒーロー --}}
        <section class="relative isolate overflow-hidden flex items-center min-h-[560px] sm:min-h-[620px] lg:min-h-[720px]">
            <div class="absolute inset-0">
                <img src="{{ asset('images/lp/hero.jpg') }}" alt="" class="h-full w-full object-cover" loading="eager" fetchpriority="high">
                <div class="absolute inset-0 bg-gradient-to-t from-ink-900/90 via-ink-900/55 to-ink-900/20"></div>
                {{-- 文字を載せる左側を写真より一段暗くし、小さな文字も読めるようにする --}}
                <div class="absolute inset-0 bg-gradient-to-r from-ink-900/85 via-ink-900/50 to-transparent"></div>
            </div>

            <div class="relative z-10 w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
                <div class="max-w-2xl">
                    <p class="text-xs font-medium tracking-[0.2em] text-brass-200 uppercase">
                        面倒な会議準備を、もっと軽やかに
                    </p>
                    <h1 class="mt-4 font-serif text-4xl sm:text-5xl lg:text-6xl font-bold leading-tight text-paper-50">
                        議題を決めるのも、<br>進めるのも――<br>
                        <span class="text-leather-200">あなた次第</span>です。
                    </h1>
                    <p class="mt-6 text-base leading-relaxed text-paper-100 max-w-lg">
                        会議の日程、次第(進行表)、メンバーの連絡先、資料が、
                        Excelやメール、LINEに散らばっていませんか。
                        「あなた(の)次第」なら、ぜんぶひとつの場所にまとまります。
                    </p>
                    <div class="mt-8 flex flex-wrap items-center gap-4">
                        <a href="{{ route('register') }}" class="inline-flex items-center px-6 py-3 rounded-md bg-leather-500 hover:bg-leather-600 text-white font-semibold shadow-md transition-colors">
                            無料ではじめる
                        </a>
                        <a href="#features" class="inline-flex items-center px-6 py-3 rounded-md border border-white/40 text-white font-medium hover:bg-white/10 transition-colors">
                            機能を見る
                        </a>
                    </div>
                    <p class="mt-4 text-xs text-paper-100/80">
                        クレジットカード登録は不要です。まずは組織名・お名前・メールアドレスだけでお試しいただけます。
                    </p>
                </div>
            </div>
        </section>

        {{-- 課題提起 --}}
        <section class="bg-paper-50 dark:bg-ink-900/40 border-y border-paper-200 dark:border-ink-700">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-20">
                <p class="text-xs font-medium tracking-[0.2em] text-leather-500 dark:text-leather-200 uppercase text-center">
                    こんなお悩みありませんか
                </p>
                <h2 class="mt-3 font-serif text-2xl sm:text-3xl font-bold text-center text-ink-800 dark:text-paper-100">
                    会議の「面倒」、放置していませんか
                </h2>

                <div class="mt-12 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach ([
                        ['title' => '次第がバラバラ', 'body' => 'Excel・Word・紙のプリントが混在し、最新版がどれか分からなくなる。', 'icon' => 'scatter'],
                        ['title' => '資料の共有が面倒', 'body' => '大きなファイルをメールで送っても開けない、容量オーバーで送れない。', 'icon' => 'file'],
                        ['title' => '引き継ぎで情報が消える', 'body' => '担当が交代するたびに、過去の記録やメンバー名簿が引き継がれない。', 'icon' => 'handoff'],
                        ['title' => '誕生日や連絡先が分からない', 'body' => 'メンバーの情報が個人のスマホや紙の名簿にしかなく、共有されていない。', 'icon' => 'members'],
                    ] as $pain)
                        <div class="bg-paper-50 dark:bg-ink-800 border border-paper-200 dark:border-ink-700 rounded-lg p-6">
                            <span class="flex h-10 w-10 items-center justify-center rounded-full bg-leather-50 dark:bg-leather-700/20 text-leather-500 dark:text-leather-200">
                                @if ($pain['icon'] === 'scatter')
                                    <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <circle cx="6" cy="7" r="1.6" /><circle cx="17" cy="6" r="1.6" /><circle cx="12" cy="13" r="1.6" /><circle cx="18" cy="17" r="1.6" /><circle cx="6" cy="17" r="1.6" />
                                    </svg>
                                @elseif ($pain['icon'] === 'file')
                                    <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M7 3h7l4 4v14H7z" /><path d="M14 3v4h4" /><path d="M9.5 13.5l2 2 3-3.5" />
                                    </svg>
                                @elseif ($pain['icon'] === 'handoff')
                                    <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M4 12h11M11 8l4 4-4 4" /><path d="M20 6v12" stroke-dasharray="2 2" />
                                    </svg>
                                @else
                                    <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <circle cx="9" cy="8" r="3" /><path d="M3 20c0-3.3 2.7-6 6-6s6 2.7 6 6" /><circle cx="18" cy="9" r="2.3" /><path d="M15.5 20c.3-2.6 2.2-4.6 4.5-4.9" />
                                    </svg>
                                @endif
                            </span>
                            <h3 class="mt-4 font-semibold text-sm text-ink-800 dark:text-paper-100">{{ $pain['title'] }}</h3>
                            <p class="mt-2 text-sm text-ink-600 dark:text-paper-100/60 leading-relaxed">{{ $pain['body'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- 機能紹介 --}}
        <section id="features" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 lg:py-28 space-y-24 lg:space-y-32">
            <div class="text-center max-w-2xl mx-auto">
                <p class="text-xs font-medium tracking-[0.2em] text-leather-500 dark:text-leather-200 uppercase">Features</p>
                <h2 class="mt-3 font-serif text-2xl sm:text-3xl font-bold text-ink-800 dark:text-paper-100">
                    「あなた(の)次第」でできること
                </h2>
            </div>

            {{-- 機能1: 次第管理 --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div class="order-2 lg:order-1">
                    <x-screenshot-placeholder label="次第(会議)画面のスクリーンショット" url="your-agenda/meetings/1" src="{{ asset('images/lp/agenda-screenshot.png') }}" />
                </div>
                <div class="order-1 lg:order-2">
                    <p class="text-xs font-medium tracking-[0.2em] text-leather-500 dark:text-leather-200 uppercase">次第管理</p>
                    <h3 class="mt-2 font-serif text-2xl font-bold text-ink-800 dark:text-paper-100">紙の次第そのままの、迷わない画面</h3>
                    <p class="mt-4 text-sm leading-relaxed text-ink-600 dark:text-paper-100/70">
                        会議名・開催日時・開催場所・Wi-Fi情報・議題・担当者を1枚にまとめて表示。
                        配布したい資料はアップロードするだけで、URLひとつで開けるようになります。
                        印刷してそのまま配布することもできます。
                    </p>
                    <ul class="mt-4 space-y-2 text-sm text-ink-600 dark:text-paper-100/70">
                        <li class="flex items-start gap-2"><span class="text-leather-500 dark:text-leather-200 mt-0.5">・</span>過去の次第を選んでそのままコピーできる</li>
                        <li class="flex items-start gap-2"><span class="text-leather-500 dark:text-leather-200 mt-0.5">・</span>議題の下に、さらに細かい項目も追加できる</li>
                        <li class="flex items-start gap-2"><span class="text-leather-500 dark:text-leather-200 mt-0.5">・</span>印刷用レイアウトをボタンひとつで表示</li>
                    </ul>
                </div>
            </div>

            {{-- 機能2: ダッシュボード --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div>
                    <p class="text-xs font-medium tracking-[0.2em] text-leather-500 dark:text-leather-200 uppercase">ダッシュボード</p>
                    <h3 class="mt-2 font-serif text-2xl font-bold text-ink-800 dark:text-paper-100">開いた瞬間に、今日やることが分かる</h3>
                    <p class="mt-4 text-sm leading-relaxed text-ink-600 dark:text-paper-100/70">
                        今後の会議予定・Googleカレンダー・今月の誕生日・資料置き場を1画面に。
                        本日が誕生日のメンバーはひと目で分かるようにハイライト表示されます。
                    </p>
                    <ul class="mt-4 space-y-2 text-sm text-ink-600 dark:text-paper-100/70">
                        <li class="flex items-start gap-2"><span class="text-leather-500 dark:text-leather-200 mt-0.5">・</span>表示する内容は組織ごとに自由に選べる</li>
                        <li class="flex items-start gap-2"><span class="text-leather-500 dark:text-leather-200 mt-0.5">・</span>お使いのGoogleカレンダーをそのまま埋め込み表示</li>
                        <li class="flex items-start gap-2"><span class="text-leather-500 dark:text-leather-200 mt-0.5">・</span>今後も便利な新機能を追加予定</li>
                    </ul>
                </div>
                <div>
                    <x-screenshot-placeholder label="ダッシュボード画面のスクリーンショット" url="your-agenda/dashboard" src="{{ asset('images/lp/dashboard-screenshot.png') }}" />
                </div>
            </div>

            {{-- 機能3: メンバー管理 --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div class="order-2 lg:order-1">
                    <x-screenshot-placeholder label="メンバー一覧画面のスクリーンショット" url="your-agenda/members" src="{{ asset('images/lp/members-screenshot.png') }}" />
                </div>
                <div class="order-1 lg:order-2">
                    <p class="text-xs font-medium tracking-[0.2em] text-leather-500 dark:text-leather-200 uppercase">メンバー管理</p>
                    <h3 class="mt-2 font-serif text-2xl font-bold text-ink-800 dark:text-paper-100">名刺のように、ひと目で分かるプロフィール</h3>
                    <p class="mt-4 text-sm leading-relaxed text-ink-600 dark:text-paper-100/70">
                        役職・所属企業・連絡先・SNSまで、メンバーごとに1枚のカードにまとまります。
                        表計算ソフトの名簿からもまとめて登録できるので、既存のデータからすぐに移行できます。
                    </p>
                    <ul class="mt-4 space-y-2 text-sm text-ink-600 dark:text-paper-100/70">
                        <li class="flex items-start gap-2"><span class="text-leather-500 dark:text-leather-200 mt-0.5">・</span>一覧は表形式・カード形式を切り替え可能</li>
                        <li class="flex items-start gap-2"><span class="text-leather-500 dark:text-leather-200 mt-0.5">・</span>役職を登録しておけば、みんなの肩書きもすぐ分かる</li>
                        <li class="flex items-start gap-2"><span class="text-leather-500 dark:text-leather-200 mt-0.5">・</span>誕生日を自動抽出してダッシュボードに表示</li>
                    </ul>
                </div>
            </div>

            {{-- 機能4: 外部共有リンク・資料共有 --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div>
                    <p class="text-xs font-medium tracking-[0.2em] text-leather-500 dark:text-leather-200 uppercase">外部共有</p>
                    <h3 class="mt-2 font-serif text-2xl font-bold text-ink-800 dark:text-paper-100">リンクひとつで、外部の人にも次第を共有</h3>
                    <p class="mt-4 text-sm leading-relaxed text-ink-600 dark:text-paper-100/70">
                        次第ごとに、ログイン不要で閲覧できる公開リンクを発行できます。
                        取引先や外部のゲストにも、URLを送るだけで次第を確認してもらえます。
                    </p>
                    <ul class="mt-4 space-y-2 text-sm text-ink-600 dark:text-paper-100/70">
                        <li class="flex items-start gap-2"><span class="text-leather-500 dark:text-leather-200 mt-0.5">・</span>公開リンクはいつでも再発行・無効化できる</li>
                        <li class="flex items-start gap-2"><span class="text-leather-500 dark:text-leather-200 mt-0.5">・</span>Wi-Fi情報やメモなど、内部向けの情報は公開リンクに表示されない</li>
                        <li class="flex items-start gap-2"><span class="text-leather-500 dark:text-leather-200 mt-0.5">・</span>組織内で共有できる「資料置き場」も完備、次第は会議ごとに個別ダウンロードも可能</li>
                    </ul>
                </div>
                <div>
                    <x-screenshot-placeholder label="次第の外部共有リンクのスクリーンショット" url="your-agenda/meetings/1" src="{{ asset('images/lp/public-link-screenshot.png') }}" />
                </div>
            </div>

            {{-- 機能5: AI議事録(プラス限定) --}}
            @php
                // 実画面のスクリーンショットを public/images/lp/minutes-screenshot.png に
                // 置けば自動で差し替わる。無い間はプレースホルダーを表示する。
                $minutesScreenshot = file_exists(public_path('images/lp/minutes-screenshot.png'))
                    ? asset('images/lp/minutes-screenshot.png')
                    : null;
            @endphp
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div class="order-2 lg:order-1">
                    <x-screenshot-placeholder label="AI議事録画面のスクリーンショット" url="your-agenda/meetings/1/minutes" :src="$minutesScreenshot" />
                </div>
                <div class="order-1 lg:order-2">
                    <p class="flex items-center gap-2 text-xs font-medium tracking-[0.2em] text-leather-500 dark:text-leather-200 uppercase">
                        AI議事録
                        <span class="inline-flex items-center rounded-full bg-leather-50 dark:bg-leather-400/30 px-2 py-0.5 text-[11px] font-semibold tracking-normal normal-case text-leather-600 dark:text-leather-100">プラス限定</span>
                    </p>
                    <h3 class="mt-2 font-serif text-2xl font-bold text-ink-800 dark:text-paper-100">会議が終わったら、議事録はAIにおまかせ</h3>
                    <p class="mt-4 text-sm leading-relaxed text-ink-600 dark:text-paper-100/70">
                        会議の文字起こしを貼り付けるだけで、次第の流れに沿って議事録の下書きを作成します。
                        議案や資料の中身もふまえてまとめるので、一から書くよりずっと手直しが楽になります。
                    </p>
                    <ul class="mt-4 space-y-2 text-sm text-ink-600 dark:text-paper-100/70">
                        <li class="flex items-start gap-2"><span class="text-leather-500 dark:text-leather-200 mt-0.5">・</span>次第の項目ごとに、発言や決まったことを整理</li>
                        <li class="flex items-start gap-2"><span class="text-leather-500 dark:text-leather-200 mt-0.5">・</span>作成後は自由に手直しでき、そのまま印刷・PDF保存</li>
                        <li class="flex items-start gap-2"><span class="text-leather-500 dark:text-leather-200 mt-0.5">・</span>文字起こしは、お使いの録音アプリなどで作ったものをそのまま使える</li>
                    </ul>
                </div>
            </div>
        </section>

        {{-- 選ばれる理由 --}}
        <section class="bg-paper-50 dark:bg-ink-900/40 border-y border-paper-200 dark:border-ink-700">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-20">
                <p class="text-xs font-medium tracking-[0.2em] text-leather-500 dark:text-leather-200 uppercase text-center">Why Your agenda</p>
                <h2 class="mt-3 font-serif text-2xl sm:text-3xl font-bold text-center text-ink-800 dark:text-paper-100">
                    選ばれる理由
                </h2>

                <div class="mt-12 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                    @foreach ([
                        ['title' => 'ほかの組織に情報が漏れる心配がない', 'body' => '組織ごとにデータを完全に分けているので、安心してお使いいただけます。'],
                        ['title' => '案内状づくりに悩まなくていい', 'body' => '会議の情報から、PDF・メール・LINE用の案内文を自動で作ってくれます。'],
                        ['title' => '印刷しても読みやすい', 'body' => '紙の次第そのままのレイアウトで、印刷用ボタンもワンクリック。'],
                        ['title' => '外部の人にも、リンクひとつで共有できる', 'body' => 'ログインしていない人でも、そのリンクから次第を確認できます。'],
                    ] as $reason)
                        <div>
                            <div class="h-1 w-8 bg-brass-400 rounded-full"></div>
                            <h3 class="mt-4 font-semibold text-sm text-ink-800 dark:text-paper-100">{{ $reason['title'] }}</h3>
                            <p class="mt-2 text-sm text-ink-600 dark:text-paper-100/60 leading-relaxed">{{ $reason['body'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- 料金 --}}
        @php
            $plans = [
                [
                    'name' => 'スタンダード',
                    'price' => config('billing.monthly_price_yen'),
                    'lead' => '会議の準備と運営に必要なものが、ひと通りそろいます。',
                    'recommended' => false,
                    'features' => [
                        'メンバー・会議・次第の管理を無制限に利用',
                        '2GBの保存容量',
                        '見るだけのメンバーも追加できる',
                        '解約時のデータ一括ダウンロードに対応',
                    ],
                ],
                [
                    'name' => 'プラス',
                    'price' => config('billing.plus_price_yen'),
                    'lead' => '会議のあとの議事録づくりまで、まとめて楽になります。',
                    'recommended' => true,
                    'features' => [
                        'スタンダードのすべての機能',
                        'AIが議事録の下書きを作成',
                        '次第・議案・資料の内容をふまえてまとめる',
                        '仕上げた議事録は印刷・PDF保存して配布できる',
                    ],
                ],
            ];
        @endphp
        <section id="pricing" class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-20 lg:py-28 text-center">
            <p class="text-xs font-medium tracking-[0.2em] text-leather-500 dark:text-leather-200 uppercase">Pricing</p>
            <h2 class="mt-3 font-serif text-2xl sm:text-3xl font-bold text-ink-800 dark:text-paper-100">
                毎月、タバコ1箱分。
            </h2>
            <p class="mt-3 text-sm text-ink-600 dark:text-paper-100/70">
                それだけで、会議の準備がまるごと楽になります。<br class="sm:hidden">議事録までおまかせなら、2箱分。
            </p>

            <div class="mt-10 grid grid-cols-1 md:grid-cols-2 gap-6 text-left">
                @foreach ($plans as $plan)
                    <div @class([
                        'relative flex flex-col rounded-xl p-8 sm:p-10 bg-paper-50 dark:bg-ink-800',
                        'border-2 border-leather-400 dark:border-leather-300 shadow-xl' => $plan['recommended'],
                        'border border-paper-200 dark:border-ink-700 shadow-md' => ! $plan['recommended'],
                    ])>
                        @if ($plan['recommended'])
                            <span class="absolute -top-3 left-1/2 -translate-x-1/2 inline-flex items-center rounded-full bg-leather-500 px-3 py-1 text-xs font-semibold text-white shadow-sm">
                                議事録もおまかせ
                            </span>
                        @endif
                        <h3 class="font-serif text-xl font-bold text-ink-800 dark:text-paper-100">{{ $plan['name'] }}</h3>
                        <p class="mt-2 text-sm text-ink-600 dark:text-paper-100/70 leading-relaxed">{{ $plan['lead'] }}</p>
                        <p class="mt-6 text-xs text-ink-500 dark:text-paper-100/60">1組織あたり</p>
                        <p class="mt-1 font-serif text-4xl font-bold text-ink-800 dark:text-paper-100">
                            &yen; <span class="text-leather-500 dark:text-leather-200">{{ number_format($plan['price']) }}</span> <span class="text-base font-normal text-ink-500 dark:text-paper-100/60">/ 月(税込)</span>
                        </p>
                        <ul class="mt-6 text-sm text-ink-600 dark:text-paper-100/70 space-y-2">
                            @foreach ($plan['features'] as $feature)
                                <li class="flex items-start gap-2"><span class="text-leather-500 dark:text-leather-200 mt-0.5">✓</span>{{ $feature }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </div>

            <p class="mt-8 text-sm text-leather-500 dark:text-leather-200 font-medium">
                まずは14日間、無料でお試しいただけます(クレジットカード登録不要)
            </p>
            <p class="mt-2 text-xs text-ink-500 dark:text-paper-100/60 leading-relaxed">
                無料お試し中は、プラスの機能も含めてすべてお使いいただけます。プランはご契約後もいつでも切り替えられます。
            </p>
            <a href="{{ route('register') }}" class="mt-8 inline-flex items-center px-6 py-3 rounded-md bg-leather-500 hover:bg-leather-600 text-white font-semibold shadow-md transition-colors">
                無料ではじめる
            </a>
        </section>

        {{-- 導入の流れ --}}
        <section class="bg-paper-50 dark:bg-ink-900/40 border-y border-paper-200 dark:border-ink-700">
            <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-20">
                <p class="text-xs font-medium tracking-[0.2em] text-leather-500 dark:text-leather-200 uppercase text-center">Getting Started</p>
                <h2 class="mt-3 font-serif text-2xl sm:text-3xl font-bold text-center text-ink-800 dark:text-paper-100">
                    導入の流れ
                </h2>

                <ol class="mt-12 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                    @foreach ([
                        ['title' => '無料登録', 'body' => '組織名・お名前・メールアドレスを入力するだけ。'],
                        ['title' => '組織情報を設定', 'body' => 'ヘッダー画像やGoogleカレンダーIDを設定。'],
                        ['title' => 'メンバーを登録', 'body' => '表計算ソフトのデータからまとめて登録できます。'],
                        ['title' => '会議・次第を作成', 'body' => 'URLひとつで議案をメンバーに共有。'],
                    ] as $index => $step)
                        <li>
                            <span class="font-serif text-2xl text-leather-500 dark:text-leather-200">{{ sprintf('%02d', $index + 1) }}</span>
                            <h3 class="mt-2 font-semibold text-sm text-ink-800 dark:text-paper-100">{{ $step['title'] }}</h3>
                            <p class="mt-1 text-sm text-ink-600 dark:text-paper-100/60 leading-relaxed">{{ $step['body'] }}</p>
                        </li>
                    @endforeach
                </ol>
            </div>
        </section>

        {{-- FAQ --}}
        <section id="faq" class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-20 lg:py-28">
            <p class="text-xs font-medium tracking-[0.2em] text-leather-500 dark:text-leather-200 uppercase text-center">FAQ</p>
            <h2 class="mt-3 font-serif text-2xl sm:text-3xl font-bold text-center text-ink-800 dark:text-paper-100">
                よくある質問
            </h2>

            <div class="mt-10 space-y-3">
                @foreach ([
                    ['q' => '無料お試し期間はありますか?', 'a' => '登録から14日間、クレジットカードのご登録なしで、プラスの機能も含めたすべての機能をお試しいただけます。14日を過ぎるとお支払い情報のご登録が必要になります。'],
                    ['q' => 'スタンダードとプラスの違いは?', 'a' => '違いは、AIによる議事録の下書き作成を使えるかどうかだけです。そのほかの機能や保存容量は同じです。プランはご契約後もいつでも切り替えられ、差額は次回のご請求に反映されます。'],
                    ['q' => '録音から直接議事録を作れますか?', 'a' => '録音データそのものには対応していません。スマートフォンの録音アプリやオンライン会議ツールなどで作った文字起こしを貼り付けてお使いください。'],
                    ['q' => '複数のグループや部署でも使えますか?', 'a' => '組織単位でのご契約となります。グループ・部署ごとにご利用いただく場合は、それぞれ組織登録をお願いしております。'],
                    ['q' => 'セキュリティは大丈夫ですか?', 'a' => '組織ごとにデータを完全に分離しており、他組織のデータには一切アクセスできない設計になっています。'],
                    ['q' => '解約したらデータはどうなりますか?', 'a' => '解約前に、作成した次第・議案を一括でダウンロードいただけます。データを手元に残したまま解約できます。'],
                    ['q' => '導入にどれくらい時間がかかりますか?', 'a' => '組織登録は数分で完了します。メンバー登録もCSVデータでまとめて登録できるので、既存の名簿からすぐに移行できます。'],
                ] as $item)
                    <details class="group bg-paper-50 dark:bg-ink-800 border border-paper-200 dark:border-ink-700 rounded-lg px-5 py-4">
                        <summary class="flex items-center justify-between cursor-pointer list-none font-medium text-sm text-ink-800 dark:text-paper-100">
                            {{ $item['q'] }}
                            <svg viewBox="0 0 24 24" class="h-4 w-4 shrink-0 text-leather-500 dark:text-leather-200 transition-transform group-open:rotate-45" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                                <path d="M12 5v14M5 12h14" />
                            </svg>
                        </summary>
                        <p class="mt-3 text-sm text-ink-600 dark:text-paper-100/70 leading-relaxed">{{ $item['a'] }}</p>
                    </details>
                @endforeach
            </div>
        </section>

        {{-- クロージングCTA --}}
        <section class="relative overflow-hidden bg-ink-900">
            <div class="pointer-events-none absolute -top-24 -right-24 h-72 w-72 rounded-full bg-brass-400/15 blur-3xl"></div>
            <div class="relative max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-20 text-center">
                <p class="font-serif text-3xl sm:text-4xl font-bold text-paper-100">
                    すべては、<br class="sm:hidden">あなた次第。
                </p>
                <p class="mt-4 text-sm text-paper-100/60">
                    まずは無料で、組織の次第をひとつにまとめてみませんか。
                </p>
                <a href="{{ route('register') }}" class="mt-8 inline-flex items-center px-8 py-3 rounded-md bg-brass-400 hover:bg-brass-300 text-ink-900 font-semibold shadow-md transition-colors">
                    無料ではじめる
                </a>
            </div>
        </section>

        {{-- フッター --}}
        <footer class="bg-paper-100 dark:bg-night">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 flex flex-col items-center gap-3">
                <nav class="flex flex-wrap justify-center gap-x-6 gap-y-2 text-xs text-ink-500 dark:text-paper-100/60">
                    <a href="{{ route('legal.tokushoho') }}" class="hover:text-leather-500 dark:hover:text-leather-200 transition-colors">特定商取引法に基づく表記</a>
                    <a href="{{ route('legal.terms') }}" class="hover:text-leather-500 dark:hover:text-leather-200 transition-colors">利用規約</a>
                    <a href="{{ route('legal.privacy') }}" class="hover:text-leather-500 dark:hover:text-leather-200 transition-colors">プライバシーポリシー</a>
                </nav>
                <p class="text-xs text-ink-500 dark:text-paper-100/60">&copy; {{ date('Y') }} あなた(の)次第</p>
            </div>
        </footer>
    </body>
</html>
