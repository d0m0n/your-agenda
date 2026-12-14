<x-app-layout>
    <x-slot name="title">{{ $meeting->organization->name }}の次第 | {{ $meeting->name }}</x-slot>

    <x-slot name="header">
        <x-meeting-header :meeting="$meeting">
            <x-slot name="actions">
                <button type="button" onclick="window.print()" class="text-leather-500 dark:text-leather-200 hover:underline">
                    {{ __('印刷') }}
                </button>
                @can('manage')
                    {{-- 外部共有リンク欄はオーバーレイ(x-modal)で表示する。ヘッダーの
                         ボタンとモーダルはDOM上別々の場所にあるが、x-confirm-delete-button
                         と同じくwindowイベント(open-modal/close-modal)経由で
                         橋渡しされるため、Alpineストアは不要。 --}}
                    <button type="button" x-data x-on:click="$dispatch('open-modal', 'share-meeting-link')" class="text-leather-500 dark:text-leather-200 hover:underline">
                        {{ __('共有') }}
                    </button>
                    <a href="{{ route('meetings.export', $meeting) }}" class="text-leather-500 dark:text-leather-200 hover:underline">
                        {{ __('ダウンロード') }}
                    </a>
                @endcan
            </x-slot>
        </x-meeting-header>
    </x-slot>

    @if ($meeting->headerImageUrl())
        <x-slot name="headerImage">
            <img src="{{ $meeting->headerImageUrl() }}" alt="" class="print-hidden w-full max-h-64 object-cover">
        </x-slot>
    @endif

    <div class="py-12 print:py-0">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 print:max-w-none print:mx-0 print:px-0">

            @can('manage')
                <x-modal name="share-meeting-link" max-width="md">
                    <div class="print-hidden p-6">
                        <h3 class="font-serif text-lg font-semibold text-ink-800 dark:text-paper-100">{{ __('外部共有リンク') }}</h3>
                        @if ($meeting->public_token)
                            <p class="mt-1 text-xs text-ink-500 dark:text-ink-200">
                                {{ __('このリンクを知っている人は誰でも、ログインなしで次第を閲覧できます(Wi-Fi情報・メモは表示されません)。') }}
                            </p>
                            <div x-data="{ copied: false }" class="mt-3 flex flex-wrap items-center gap-2">
                                <input type="text" readonly value="{{ $meeting->publicUrl() }}" x-ref="publicUrlInput" onclick="this.select()"
                                    class="flex-1 min-w-0 text-sm rounded-md border-paper-200 dark:border-ink-600 dark:bg-ink-900 dark:text-paper-100" />
                                <button type="button" @click="if (await copyText($refs.publicUrlInput.value)) { copied = true; setTimeout(() => copied = false, 2000) }"
                                    class="text-sm font-medium text-leather-500 dark:text-leather-200 hover:underline">
                                    <span x-show="!copied">{{ __('コピー') }}</span>
                                    <span x-show="copied" x-cloak>{{ __('コピーしました') }}</span>
                                </button>
                                <form method="POST" action="{{ route('meetings.public-link.enable', $meeting) }}">
                                    @csrf
                                    <button type="submit" class="text-sm font-medium text-leather-500 dark:text-leather-200 hover:underline">{{ __('再発行') }}</button>
                                </form>
                                <x-confirm-delete-button
                                    id="disable-public-link"
                                    :action="route('meetings.public-link.disable', $meeting)"
                                    :message="__('公開リンクを無効化しますか?現在のリンクは使えなくなります。')"
                                    :confirm-label="__('無効化する')">
                                    {{ __('無効化') }}
                                </x-confirm-delete-button>
                            </div>
                        @else
                            <p class="mt-1 text-xs text-ink-500 dark:text-ink-200">
                                {{ __('外部の人にも、ログイン不要で次第を共有できるリンクを発行できます。') }}
                            </p>
                            <form method="POST" action="{{ route('meetings.public-link.enable', $meeting) }}" class="mt-3">
                                @csrf
                                <button type="submit" class="inline-flex items-center text-sm font-medium text-leather-500 dark:text-leather-200 hover:underline">
                                    {{ __('公開リンクを発行する') }}
                                </button>
                            </form>
                        @endif

                        <div class="mt-6 flex justify-end">
                            <x-secondary-button type="button" x-on:click="$dispatch('close')">
                                {{ __('閉じる') }}
                            </x-secondary-button>
                        </div>
                    </div>
                </x-modal>
            @endcan

            {{-- 紙の次第を1枚のシートに見立て、日時・次第・Wi-Fi/メモを
                 別々のカードに分けず、区切り線だけで続けて表示する。 --}}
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
                    @php
                        // 解約・トライアル終了後は次第の閲覧自体は可能だが、リンク先の
                        // 議案データ(sites/materials)は開けない。ルート側(sites.open/
                        // materials.download)でも確実にブロックされるが、クリックして
                        // からペイウォールに弾かれる体験を避けるため、ここでもリンクを
                        // 出し分ける。
                        $hasActiveAccess = $meeting->organization->hasActiveAccess();
                    @endphp
                    <ol class="space-y-4">
                        @forelse ($meeting->topLevelAgendaItems as $index => $item)
                            <li class="border-b border-paper-200/60 dark:border-ink-700/60 pb-4 last:border-b-0 last:pb-0">
                                <div class="flex items-center justify-between gap-4">
                                    <p class="text-sm font-medium text-ink-800 dark:text-paper-100">
                                        <span class="font-serif text-leather-500 dark:text-leather-200">{{ $index + 1 }}.</span>
                                        @if ($item->linkUrl() && $hasActiveAccess)
                                            <a href="{{ $item->linkUrl() }}" target="_blank" rel="noopener noreferrer" class="text-leather-500 dark:text-leather-200 hover:underline">{{ $item->title }}<svg class="print-hidden inline h-3.5 w-3.5 ml-0.5 align-text-top" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 3H7a2 2 0 00-2 2v14a2 2 0 002 2h10a2 2 0 002-2V8z" /><path d="M14 3v5h5" /></svg></a>
                                        @elseif ($item->linkUrl())
                                            <span class="text-ink-400 dark:text-ink-300" title="{{ __('お支払い情報の登録後に閲覧できます') }}">
                                                {{ $item->title }}
                                                <svg class="inline h-3.5 w-3.5 align-text-top" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="11" width="18" height="10" rx="2" /><path d="M7 11V7a5 5 0 0110 0v4" /></svg>
                                            </span>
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
                                                    @if ($child->linkUrl() && $hasActiveAccess)
                                                        <a href="{{ $child->linkUrl() }}" target="_blank" rel="noopener noreferrer" class="text-leather-500 dark:text-leather-200 hover:underline">{{ $child->title }}<svg class="print-hidden inline h-3.5 w-3.5 ml-0.5 align-text-top" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 3H7a2 2 0 00-2 2v14a2 2 0 002 2h10a2 2 0 002-2V8z" /><path d="M14 3v5h5" /></svg></a>
                                                    @elseif ($child->linkUrl())
                                                        <span class="text-ink-400 dark:text-ink-300" title="{{ __('お支払い情報の登録後に閲覧できます') }}">
                                                            {{ $child->title }}
                                                            <svg class="inline h-3.5 w-3.5 align-text-top" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="11" width="18" height="10" rx="2" /><path d="M7 11V7a5 5 0 0110 0v4" /></svg>
                                                        </span>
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

                {{-- 付記: Wi-Fi情報・メモ --}}
                @if ($meeting->wifi_ssid || $meeting->wifi_password || $meeting->memo)
                    <div class="border-t border-dashed border-paper-200 dark:border-ink-600 bg-paper-200/40 dark:bg-ink-900/30 px-6 py-6 sm:px-10 space-y-5">
                        @if ($meeting->wifi_ssid || $meeting->wifi_password)
                            <div>
                                <h3 class="text-xs font-semibold tracking-wide text-ink-500 dark:text-ink-200 uppercase mb-3">{{ __('Wi-Fi情報') }}</h3>
                                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                                    <div>
                                        <dt class="text-ink-500 dark:text-ink-200">{{ __('Wi-Fi SSID') }}</dt>
                                        <dd class="flex flex-wrap items-center gap-x-3 gap-y-1 text-ink-800 dark:text-paper-100">
                                            <span class="font-mono break-all">{{ $meeting->wifi_ssid ?? '-' }}</span>
                                            @if ($meeting->wifi_ssid)
                                                {{-- 会議当日にスマホで接続する場面を想定し、タップでコピーできるようにする --}}
                                                <button type="button" x-data="{ copied: false }"
                                                    x-on:click="if (await copyText(@js($meeting->wifi_ssid))) { copied = true; setTimeout(() => copied = false, 2000) }"
                                                    class="print-hidden inline-flex items-center px-2 py-1 rounded-md border border-ink-100 dark:border-ink-600 text-xs text-leather-500 dark:text-leather-200 hover:bg-paper-200/60 dark:hover:bg-ink-700"
                                                    aria-label="{{ __(':label をコピー', ['label' => __('Wi-Fi SSID')]) }}">
                                                    <span x-show="!copied">{{ __('コピー') }}</span>
                                                    <span x-show="copied" x-cloak>{{ __('コピーしました') }}</span>
                                                </button>
                                            @endif
                                        </dd>
                                    </div>
                                    <div>
                                        <dt class="text-ink-500 dark:text-ink-200">{{ __('Wi-Fi パスワード') }}</dt>
                                        <dd class="flex flex-wrap items-center gap-x-3 gap-y-1 text-ink-800 dark:text-paper-100">
                                            <span class="font-mono break-all">{{ $meeting->wifi_password ?? '-' }}</span>
                                            @if ($meeting->wifi_password)
                                                {{-- 会議当日にスマホで接続する場面を想定し、タップでコピーできるようにする --}}
                                                <button type="button" x-data="{ copied: false }"
                                                    x-on:click="if (await copyText(@js($meeting->wifi_password))) { copied = true; setTimeout(() => copied = false, 2000) }"
                                                    class="print-hidden inline-flex items-center px-2 py-1 rounded-md border border-ink-100 dark:border-ink-600 text-xs text-leather-500 dark:text-leather-200 hover:bg-paper-200/60 dark:hover:bg-ink-700"
                                                    aria-label="{{ __(':label をコピー', ['label' => __('Wi-Fi パスワード')]) }}">
                                                    <span x-show="!copied">{{ __('コピー') }}</span>
                                                    <span x-show="copied" x-cloak>{{ __('コピーしました') }}</span>
                                                </button>
                                            @endif
                                        </dd>
                                    </div>
                                </dl>
                            </div>
                        @endif

                        @if ($meeting->memo)
                            <div>
                                <h3 class="text-xs font-semibold tracking-wide text-ink-500 dark:text-ink-200 uppercase mb-3">{{ __('メモ') }}</h3>
                                <p class="text-sm text-ink-800 dark:text-paper-100 whitespace-pre-wrap">{{ $meeting->memo }}</p>
                            </div>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
