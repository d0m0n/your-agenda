<x-app-layout>
    <x-slot name="title">{{ $meeting->organization->name }}の次第 | {{ $meeting->name }}の案内文</x-slot>

    <x-slot name="header">
        <x-meeting-header :meeting="$meeting" />
    </x-slot>

    <div class="py-6 sm:py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="bg-paper-50 dark:bg-ink-800 overflow-hidden shadow-sm sm:rounded-lg p-6" x-data="{ tab: 'pdf' }">
                <h3 class="text-sm font-semibold text-ink-600 dark:text-ink-100 mb-1">{{ __('案内文作成') }}</h3>
                <p class="text-xs text-ink-500 dark:text-ink-200 mb-4">{{ __('会議情報から自動作成した例文です。内容を手直ししてから保存できます。') }}</p>

                <div class="grid grid-cols-3 sm:flex gap-1 border-b border-paper-200 dark:border-ink-700 mb-4" role="tablist">
                    <button type="button" @click="tab = 'pdf'"
                        :class="tab === 'pdf' ? 'border-leather-500 text-leather-500 dark:text-leather-200' : 'border-transparent text-ink-500 dark:text-ink-200'"
                        class="px-2 sm:px-4 py-2 text-sm font-medium border-b-2 -mb-px whitespace-nowrap">{{ __('PDF案内文') }}</button>
                    <button type="button" @click="tab = 'email'"
                        :class="tab === 'email' ? 'border-leather-500 text-leather-500 dark:text-leather-200' : 'border-transparent text-ink-500 dark:text-ink-200'"
                        class="px-2 sm:px-4 py-2 text-sm font-medium border-b-2 -mb-px whitespace-nowrap">{{ __('メール本文') }}</button>
                    <button type="button" @click="tab = 'line'"
                        :class="tab === 'line' ? 'border-leather-500 text-leather-500 dark:text-leather-200' : 'border-transparent text-ink-500 dark:text-ink-200'"
                        class="px-2 sm:px-4 py-2 text-sm font-medium border-b-2 -mb-px whitespace-nowrap">{{ __('LINE本文') }}</button>
                </div>

                @foreach (['pdf' => __('PDF案内文'), 'email' => __('メール本文'), 'line' => __('LINE本文')] as $type => $label)
                    <div x-show="tab === '{{ $type }}'" x-cloak>
                        <form method="POST" action="{{ route('meetings.invitation.update', $meeting) }}" class="space-y-3">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="type" value="{{ $type }}">
                            @if ($type === 'pdf')
                                <ul class="list-disc pl-5 space-y-1 text-xs text-ink-500 dark:text-ink-200">
                                    <li>{{ __('行の先頭に') }} <span class="font-mono">&gt;&gt;</span> {{ __('を付けると、その行だけ右揃えで表示されます(差出人情報など)。') }}</li>
                                    <li>{{ __('行に') }} <span class="font-mono">[改ページ]</span> {{ __('とだけ書くと、印刷時にそこで強制的にページを分けます(複数日程・複数プログラムの長い案内文向け)。') }}</li>
                                </ul>
                            @endif
                            {{-- スマホ(iOS)では16px未満の入力欄にフォーカスすると画面が拡大されるため、
                                 スマホ幅ではtext-base。対応ブラウザでは内容に合わせて高さが伸び、
                                 欄の中と画面の二重スクロールにならないようにする --}}
                            <textarea name="body" rows="14" aria-label="{{ $label }}"
                                class="block w-full min-h-[18rem] [field-sizing:content] text-base sm:text-sm font-mono border-paper-200 dark:border-ink-600 dark:bg-ink-900 dark:text-paper-100 rounded-md shadow-sm">{{ old('type') === $type ? old('body') : $invitationBodies[$type] }}</textarea>
                            @if (old('type') === $type)
                                <x-input-error :messages="$errors->get('body')" class="mt-2" />
                            @endif

                            {{-- 長い本文を編集中でも保存できるよう、スマホ幅では画面下端に固定する --}}
                            <div class="sticky bottom-0 -mx-6 px-6 py-3 sm:static sm:mx-0 sm:px-0 sm:py-0 bg-paper-50/95 dark:bg-ink-800/95 sm:bg-transparent sm:dark:bg-transparent border-t border-paper-200 dark:border-ink-700 sm:border-0 flex flex-wrap items-center gap-x-4 gap-y-2">
                                <x-primary-button>{{ __('保存') }}</x-primary-button>

                                @if ($type === 'pdf')
                                    <a href="{{ route('meetings.invitation.pdf', $meeting) }}" target="_blank" class="py-1 text-sm text-leather-500 dark:text-leather-200 hover:underline">
                                        {{ __('印刷 / PDF保存') }}
                                    </a>
                                @else
                                    <button type="button" x-data="{ copied: false }"
                                        @click="if (await copyText($el.closest('form').querySelector('textarea').value)) { copied = true; setTimeout(() => copied = false, 2000) }"
                                        class="py-1 text-sm text-leather-500 dark:text-leather-200 hover:underline">
                                        <span x-show="!copied">{{ __('コピー') }}</span>
                                        <span x-show="copied" x-cloak>{{ __('コピーしました') }}</span>
                                    </button>
                                    {{-- スマホでは共有シートからメール・LINEアプリへそのまま渡せる(Web Share API対応ブラウザのみ表示) --}}
                                    <button type="button" x-data x-show="!!navigator.share" x-cloak
                                        @click="navigator.share({ text: $el.closest('form').querySelector('textarea').value }).catch(() => {})"
                                        class="py-1 text-sm text-leather-500 dark:text-leather-200 hover:underline">
                                        {{ $type === 'line' ? __('LINEなどで共有') : __('メールなどで共有') }}
                                    </button>
                                @endif

                                @if ($meeting->{'invitation_'.$type.'_body'})
                                    <x-confirm-delete-button
                                        :id="'reset-invitation-'.$type"
                                        :action="route('meetings.invitation.reset', [$meeting, $type])"
                                        :message="__('編集内容を破棄して、自動生成された例文に戻しますか?')"
                                        :confirm-label="__('テンプレートに戻す')"
                                        class="py-1 text-sm">
                                        {{ __('テンプレートに戻す') }}
                                    </x-confirm-delete-button>
                                @endif
                            </div>
                        </form>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</x-app-layout>
