<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="robots" content="noindex">

        @include('layouts.theme-init')
        @include('layouts._favicon')

        <title>{{ $meeting->organization->name }}の次第 | {{ $meeting->name }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Shippori+Mincho:wght@500;600;700;800&family=Zen+Kaku+Gothic+New:wght@400;500;700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-paper-100 dark:bg-night text-ink-800 dark:text-paper-100 print:bg-white">

        {{-- 簡易ヘッダー: ログイン画面等へのナビはなく、ブランドと印刷ボタンのみ --}}
        <header class="print-hidden border-b border-paper-200 dark:border-ink-700">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 h-14 flex items-center justify-between">
                <a href="{{ url('/lp') }}" class="flex items-center gap-2">
                    <x-brand-mark class="h-6 w-6 text-leather-400" />
                    <span class="font-serif font-semibold text-sm text-ink-800 dark:text-paper-100">あなた(の)次第</span>
                </a>
                <button type="button" onclick="window.print()" class="text-sm text-leather-500 dark:text-leather-200 hover:underline">
                    {{ __('印刷') }}
                </button>
            </div>
        </header>

        <div class="py-6 sm:py-12 print:py-0">
            <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 print:max-w-none print:mx-0 print:px-0">

                <div class="print-sheet bg-paper-50 dark:bg-ink-800 shadow-md sm:rounded-lg overflow-hidden border border-paper-200 dark:border-ink-700 print:rounded-none">

                    {{-- 表題部: 会議名・開催日時・開催場所 --}}
                    <div class="px-6 pt-8 pb-6 sm:px-10 border-b border-dashed border-paper-200 dark:border-ink-600">
                        <p class="text-xs font-medium tracking-[0.2em] text-leather-500 dark:text-leather-200 uppercase">
                            {{ $meeting->organization->name }}
                        </p>
                        <h1 class="mt-1 font-serif text-2xl font-semibold text-ink-800 dark:text-paper-100">
                            {{ $meeting->name }} {{ __('次第') }}
                        </h1>
                        <dl class="mt-5 flex flex-wrap gap-x-10 gap-y-2 text-sm">
                            <div class="flex items-baseline gap-2">
                                <dt class="text-ink-500 dark:text-ink-200">{{ __('開催日時') }}</dt>
                                <dd class="font-medium text-ink-800 dark:text-paper-100">{{ $meeting->scheduleLabel() ?? '-' }}</dd>
                            </div>
                            <div class="flex items-baseline gap-2">
                                <dt class="text-ink-500 dark:text-ink-200">{{ __('開催場所') }}</dt>
                                <dd class="font-medium text-ink-800 dark:text-paper-100">{{ $meeting->location ?? '-' }}</dd>
                            </div>
                        </dl>
                    </div>

                    {{-- 次第本体 --}}
                    <div class="px-6 py-6 sm:px-10">
                        <ol class="space-y-4">
                            @forelse ($meeting->topLevelAgendaItems as $index => $item)
                                <li class="border-b border-paper-200 dark:border-ink-700 pb-4 last:border-b-0 last:pb-0">
                                    <div class="flex items-center justify-between gap-4">
                                        <p class="text-sm font-medium text-ink-800 dark:text-paper-100">
                                            <span class="font-serif text-leather-500 dark:text-leather-200">{{ $index + 1 }}.</span>
                                            @if ($item->publicLinkUrl())
                                                <a href="{{ $item->publicLinkUrl() }}" target="_blank" rel="noopener noreferrer" class="text-leather-500 dark:text-leather-200 hover:underline">{{ $item->title }}<svg class="print-hidden inline h-3.5 w-3.5 ml-0.5 align-text-top" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 3H7a2 2 0 00-2 2v14a2 2 0 002 2h10a2 2 0 002-2V8z" /><path d="M14 3v5h5" /></svg></a>
                                            @else
                                                {{ $item->title }}
                                            @endif
                                        </p>
                                        @if ($item->assigneeLabel())
                                            <p class="text-sm text-ink-500 dark:text-ink-200 text-right shrink-0 max-w-[45%]">{{ $item->assigneeLabel() }}</p>
                                        @endif
                                    </div>

                                    @if ($item->children->isNotEmpty())
                                        <ol class="mt-3 ml-2 pl-3 sm:ml-6 sm:pl-4 border-l-2 border-paper-200 dark:border-ink-700 space-y-2">
                                            @foreach ($item->children as $childIndex => $child)
                                                <li class="flex items-center justify-between gap-4">
                                                    <p class="text-sm text-ink-700 dark:text-paper-200">
                                                        <span class="font-serif text-leather-500 dark:text-leather-200">{{ sprintf('%02d', $childIndex + 1) }}.</span>
                                                        @if ($child->publicLinkUrl())
                                                            <a href="{{ $child->publicLinkUrl() }}" target="_blank" rel="noopener noreferrer" class="text-leather-500 dark:text-leather-200 hover:underline">{{ $child->title }}<svg class="print-hidden inline h-3.5 w-3.5 ml-0.5 align-text-top" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 3H7a2 2 0 00-2 2v14a2 2 0 002 2h10a2 2 0 002-2V8z" /><path d="M14 3v5h5" /></svg></a>
                                                        @else
                                                            {{ $child->title }}
                                                        @endif
                                                    </p>
                                                    @if ($child->assigneeLabel())
                                                        <p class="text-sm text-ink-500 dark:text-ink-200 text-right shrink-0 max-w-[45%]">{{ $child->assigneeLabel() }}</p>
                                                    @endif
                                                </li>
                                            @endforeach
                                        </ol>
                                    @endif
                                </li>
                            @empty
                                <p class="text-sm text-ink-500 dark:text-ink-200">{{ __('次第はまだ登録されていません。') }}</p>
                            @endforelse
                        </ol>
                    </div>
                </div>

                <p class="print-hidden mt-6 text-center text-xs text-ink-500 dark:text-paper-100/60">
                    この次第は
                    <a href="{{ url('/lp') }}" class="text-leather-500 dark:text-leather-200 hover:underline">あなた(の)次第</a>
                    で作成・共有されています。
                </p>
            </div>
        </div>
    </body>
</html>
