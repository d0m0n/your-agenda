<x-app-layout>
    <x-slot name="header">
        <h2 class="font-serif text-xl font-semibold text-ink-800 dark:text-paper-100 leading-tight">
            {{ __('基本設定') }}
        </h2>
    </x-slot>

    <div class="py-6 sm:py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="bg-paper-50 dark:bg-ink-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="flex items-center justify-between gap-4 flex-wrap">
                    <div>
                        <h3 class="text-sm font-semibold text-ink-600 dark:text-ink-100">{{ __('お支払い管理') }}</h3>
                        <p class="mt-1 text-sm text-ink-500 dark:text-ink-200">{{ __('現在の契約状況') }}: {{ $organization->subscriptionStatusLabel() }}</p>
                    </div>

                    @if ($organization->stripe_id)
                        <form method="POST" action="{{ route('billing.portal') }}">
                            @csrf
                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-ink-800 dark:bg-brass-400 border border-transparent rounded-md font-semibold text-xs text-white dark:text-ink-900 uppercase tracking-widest hover:bg-ink-700 dark:hover:bg-brass-300 focus:outline-none focus:ring-2 focus:ring-leather-400 focus:ring-offset-2 dark:focus:ring-offset-ink-800 transition shrink-0">
                                {{ __('お支払い方法の変更・請求書の確認') }}
                            </button>
                        </form>
                    @endif
                </div>

                @unless ($organization->stripe_id)
                    <p class="mt-3 text-xs text-ink-500 dark:text-ink-200">
                        {{ __('お支払い情報を一度ご登録いただくと、こちらからお支払い方法の変更・請求書の確認・解約ができるようになります。') }}
                    </p>
                @else
                    <p class="mt-3 text-xs text-ink-500 dark:text-ink-200">
                        {{ __('お支払い管理ページが開きます。カード情報は当サービスのサーバーには保存されません。') }}
                    </p>
                @endunless

                <div class="mt-4 pt-4 border-t border-paper-200 dark:border-ink-700">
                    <div class="flex items-center justify-between gap-4 flex-wrap">
                        <div>
                            <p class="text-sm font-medium text-ink-600 dark:text-ink-100">{{ __('プラン') }}</p>
                            <p class="mt-1 text-xs text-ink-500 dark:text-ink-200">
                                {{ __('現在') }}: {{ $organization->plan->label() }}(&yen;{{ number_format($organization->plan->priceYen()) }}/{{ __('月・税込') }})
                            </p>
                        </div>
                        <form method="POST" action="{{ route('billing.plan.update') }}" class="flex items-center gap-2">
                            @csrf
                            @method('PUT')
                            <select name="plan" class="rounded-md border-ink-200 dark:border-ink-600 dark:bg-ink-900 text-sm text-ink-800 dark:text-paper-100 focus:border-leather-400 focus:ring-leather-400">
                                @foreach (\App\Enums\OrganizationPlan::cases() as $plan)
                                    <option value="{{ $plan->value }}" @selected($organization->plan === $plan)>
                                        {{ $plan->label() }}(&yen;{{ number_format($plan->priceYen()) }}/{{ __('月') }})
                                    </option>
                                @endforeach
                            </select>
                            <x-secondary-button type="submit">{{ __('変更する') }}</x-secondary-button>
                        </form>
                    </div>
                    <p class="mt-2 text-xs text-ink-500 dark:text-ink-200">
                        {{ __('プラスプランでは、次第・議案・資料の内容と会議の文字起こしから、AIが議事録のドラフトを自動作成できます。契約中に変更した場合、差額は次回のご請求に反映されます。') }}
                    </p>
                </div>
            </div>

            @php
                $usagePercent = $quotaBytes > 0 ? min(100, (int) round($usedBytes / $quotaBytes * 100)) : 0;
                $usageColor = match (true) {
                    $usagePercent >= 100 => 'bg-red-600',
                    $usagePercent >= 80 => 'bg-amber-500',
                    default => 'bg-leather-500',
                };
            @endphp
            <div class="bg-paper-50 dark:bg-ink-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-sm font-semibold text-ink-600 dark:text-ink-100 mb-1">{{ __('データ使用量') }}</h3>
                <p class="text-xs text-ink-500 dark:text-ink-200 mb-3">
                    {{ __('資料置き場・議案ファイル・各種画像の合計です。') }}
                </p>
                <div class="w-full bg-ink-100 dark:bg-ink-700 rounded-full h-2.5 overflow-hidden">
                    <div class="{{ $usageColor }} h-2.5 rounded-full" style="width: {{ $usagePercent }}%"></div>
                </div>
                <p class="mt-2 text-sm text-ink-600 dark:text-ink-100">
                    {{ \App\Services\StorageUsageService::formatBytes($usedBytes) }} / {{ \App\Services\StorageUsageService::formatBytes($quotaBytes) }}
                    <span class="text-ink-500 dark:text-ink-200">({{ $usagePercent }}%)</span>
                </p>
                @if ($usagePercent >= 100)
                    <p class="mt-2 text-xs text-red-600 dark:text-red-400">{{ __('容量の上限に達しています。新しいファイルはアップロードできません。不要なデータを削除してください。') }}</p>
                @endif
            </div>

            <div class="bg-paper-50 dark:bg-ink-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-sm font-semibold text-ink-600 dark:text-ink-100 mb-4">{{ __('組織情報') }}</h3>
                <p class="text-xs text-ink-500 dark:text-ink-200 mb-4">
                    <span class="text-red-600 dark:text-red-400">*</span> {{ __('は必須項目です。') }}
                </p>
                <form method="POST" action="{{ route('settings.update') }}" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div>
                        <x-input-label for="name" :value="__('組織名')" required />
                        <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $organization->name)" required />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="billing_email" :value="__('請求先メールアドレス')" />
                        <x-text-input id="billing_email" name="billing_email" type="email" class="mt-1 block w-full" :value="old('billing_email', $organization->billing_email)" />
                        <p class="mt-1 text-xs text-ink-500 dark:text-ink-200">{{ __('領収書・請求書メールの送付先です。未設定の場合はログイン用メールアドレスが使われます。請求先が別の場合のみ入力してください。') }}</p>
                        <x-input-error :messages="$errors->get('billing_email')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="google_calendar_id" :value="__('Google カレンダーID')" />
                        <x-text-input id="google_calendar_id" name="google_calendar_id" type="text" class="mt-1 block w-full"
                            :value="old('google_calendar_id', $organization->google_calendar_id)" placeholder="example@group.calendar.google.com" />
                        <p class="mt-1 text-xs text-ink-500 dark:text-ink-200">{{ __('Googleカレンダーの「設定」→「カレンダーの統合」にあるカレンダーIDを入力してください。') }}</p>
                        <x-input-error :messages="$errors->get('google_calendar_id')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="header_image" :value="__('ダッシュボードのヘッダー画像')" />
                        @if ($organization->header_image_path)
                            <img src="{{ asset('storage/'.$organization->header_image_path) }}" alt="" class="mt-2 h-24 w-full max-w-md rounded-md object-cover">
                        @endif
                        <input id="header_image" name="header_image" type="file" accept="image/jpeg,image/png,image/webp"
                            class="mt-2 block w-full text-sm text-ink-800 dark:text-paper-100 border border-ink-200 dark:border-ink-600 rounded-md cursor-pointer file:mr-3 file:px-3 file:py-1.5 file:border-0 file:rounded-l-md file:bg-ink-50 file:text-ink-600 hover:file:bg-ink-100 dark:file:bg-ink-700 dark:file:text-paper-100 dark:hover:file:bg-ink-600 focus:outline-none" />
                        <p class="mt-1 text-xs text-ink-500 dark:text-ink-200">{{ __('jpg / png / webp形式。自動でリサイズされます。') }}</p>
                        <x-input-error :messages="$errors->get('header_image')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="icon_image" :value="__('アイコン画像')" />
                        @if ($organization->icon_image_path)
                            <img src="{{ asset('storage/'.$organization->icon_image_path) }}" alt="" class="mt-2 h-16 w-16 rounded-md object-cover">
                        @endif
                        <input id="icon_image" name="icon_image" type="file" accept="image/jpeg,image/png,image/webp"
                            class="mt-2 block w-full text-sm text-ink-800 dark:text-paper-100 border border-ink-200 dark:border-ink-600 rounded-md cursor-pointer file:mr-3 file:px-3 file:py-1.5 file:border-0 file:rounded-l-md file:bg-ink-50 file:text-ink-600 hover:file:bg-ink-100 dark:file:bg-ink-700 dark:file:text-paper-100 dark:hover:file:bg-ink-600 focus:outline-none" />
                        <p class="mt-1 text-xs text-ink-500 dark:text-ink-200">{{ __('ナビゲーションメニュー左側に表示されるアイコンです。jpg / png / webp形式。自動でリサイズされます。') }}</p>
                        <x-input-error :messages="$errors->get('icon_image')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label :value="__('ダッシュボードに表示するペイン')" />
                        <div class="mt-2 space-y-2">
                            <label class="flex items-center gap-2 text-sm text-ink-600 dark:text-ink-100">
                                <input type="checkbox" name="show_meetings_pane" value="1" @checked(old('show_meetings_pane', $organization->show_meetings_pane)) class="rounded border-ink-200 dark:border-ink-600 text-leather-500 shadow-sm focus:ring-leather-400">
                                {{ __('会議一覧') }}
                            </label>
                            <label class="flex items-center gap-2 text-sm text-ink-600 dark:text-ink-100">
                                <input type="checkbox" name="show_calendar_pane" value="1" @checked(old('show_calendar_pane', $organization->show_calendar_pane)) class="rounded border-ink-200 dark:border-ink-600 text-leather-500 shadow-sm focus:ring-leather-400">
                                {{ __('カレンダー') }}
                            </label>
                            <label class="flex items-center gap-2 text-sm text-ink-600 dark:text-ink-100">
                                <input type="checkbox" name="show_birthday_pane" value="1" @checked(old('show_birthday_pane', $organization->show_birthday_pane)) class="rounded border-ink-200 dark:border-ink-600 text-leather-500 shadow-sm focus:ring-leather-400">
                                {{ __('今月の誕生日') }}
                            </label>
                            <label class="flex items-center gap-2 text-sm text-ink-600 dark:text-ink-100">
                                <input type="checkbox" name="show_materials_pane" value="1" @checked(old('show_materials_pane', $organization->show_materials_pane)) class="rounded border-ink-200 dark:border-ink-600 text-leather-500 shadow-sm focus:ring-leather-400">
                                {{ __('資料置き場') }}
                            </label>
                        </div>
                    </div>

                    <div class="flex items-center justify-end">
                        <x-primary-button>{{ __('更新') }}</x-primary-button>
                    </div>
                </form>
            </div>

            <div class="bg-paper-50 dark:bg-ink-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-sm font-semibold text-ink-600 dark:text-ink-100">{{ __('オブザーブユーザー') }}</h3>
                    <a href="{{ route('observers.index') }}" class="text-sm text-leather-500 dark:text-leather-200 hover:underline">{{ __('管理する') }}</a>
                </div>
                <p class="text-sm text-ink-500 dark:text-ink-200">{{ __('閲覧専用アカウントの作成・パスワード変更・削除ができます。') }}</p>
            </div>

            <div class="bg-paper-50 dark:bg-ink-800 overflow-hidden shadow-sm sm:rounded-lg p-6" x-data="{ tab: 'pdf' }">
                <h3 class="text-sm font-semibold text-ink-600 dark:text-ink-100 mb-1">{{ __('案内文のデフォルト') }}</h3>
                <p class="text-xs text-ink-500 dark:text-ink-200 mb-4">
                    {{ __('各会議の案内文作成画面で最初に表示されるテンプレートです。下のプレースホルダーを使うと、会議ごとの情報に自動で置き換わります。') }}
                </p>
                <p class="text-xs text-ink-500 dark:text-ink-200 mb-4">
                    {{ __('利用できるプレースホルダー') }}:
                    <span class="font-mono">{{ implode(' ', $invitationPlaceholders) }}</span>
                </p>
                <p class="text-xs text-ink-500 dark:text-ink-200 mb-4">
                    {{ __('PDF案内文では、行の先頭に') }} <span class="font-mono">&gt;&gt;</span> {{ __('を付けると、その行だけ右揃えで表示されます(差出人情報など)。') }}
                </p>
                <p class="text-xs text-ink-500 dark:text-ink-200 mb-4">
                    {{ __('行に') }} <span class="font-mono">[改ページ]</span> {{ __('とだけ書くと、印刷時にそこで強制的にページを分けます(複数日程・複数プログラムの長い案内文向け)。') }}
                </p>

                <div class="flex gap-1 border-b border-paper-200 dark:border-ink-700 mb-4">
                    <button type="button" @click="tab = 'pdf'"
                        :class="tab === 'pdf' ? 'border-leather-500 text-leather-500 dark:text-leather-200' : 'border-transparent text-ink-500 dark:text-ink-200'"
                        class="px-4 py-2 text-sm font-medium border-b-2 -mb-px">{{ __('PDF案内文') }}</button>
                    <button type="button" @click="tab = 'email'"
                        :class="tab === 'email' ? 'border-leather-500 text-leather-500 dark:text-leather-200' : 'border-transparent text-ink-500 dark:text-ink-200'"
                        class="px-4 py-2 text-sm font-medium border-b-2 -mb-px">{{ __('メール本文') }}</button>
                    <button type="button" @click="tab = 'line'"
                        :class="tab === 'line' ? 'border-leather-500 text-leather-500 dark:text-leather-200' : 'border-transparent text-ink-500 dark:text-ink-200'"
                        class="px-4 py-2 text-sm font-medium border-b-2 -mb-px">{{ __('LINE本文') }}</button>
                </div>

                @foreach (['pdf' => __('PDF案内文'), 'email' => __('メール本文'), 'line' => __('LINE本文')] as $type => $label)
                    <div x-show="tab === '{{ $type }}'" x-cloak>
                        <form method="POST" action="{{ route('settings.invitation-templates.update') }}" class="space-y-3">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="type" value="{{ $type }}">
                            <textarea name="body" rows="12"
                                class="block w-full text-sm font-mono border-paper-200 dark:border-ink-600 dark:bg-ink-900 dark:text-paper-100 rounded-md shadow-sm">{{ old('type') === $type ? old('body') : $invitationTemplates[$type] }}</textarea>
                            @if (old('type') === $type)
                                <x-input-error :messages="$errors->get('body')" class="mt-2" />
                            @endif

                            <div class="flex flex-wrap items-center gap-4">
                                <x-primary-button>{{ __('保存') }}</x-primary-button>

                                @if ($organization->{'invitation_'.$type.'_template'})
                                    <x-confirm-delete-button
                                        :id="'reset-org-invitation-'.$type"
                                        :action="route('settings.invitation-templates.reset', $type)"
                                        :message="__('編集内容を破棄して、組み込みの既定テンプレートに戻しますか?')"
                                        :confirm-label="__('既定に戻す')"
                                        class="text-sm">
                                        {{ __('既定に戻す') }}
                                    </x-confirm-delete-button>
                                @endif
                            </div>
                        </form>
                    </div>
                @endforeach
            </div>

            <div class="bg-paper-50 dark:bg-ink-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-sm font-semibold text-ink-600 dark:text-ink-100">{{ __('次第の一括ダウンロード') }}</h3>
                        <p class="mt-1 text-sm text-ink-500 dark:text-ink-200">{{ __('全会議の次第と議案ファイル、資料置き場の資料をまとめてダウンロードします。解約時のデータ持ち出しにも利用できます。') }}</p>
                    </div>
                    <a href="{{ route('settings.export') }}" class="inline-flex items-center px-4 py-2 bg-ink-800 dark:bg-brass-400 border border-transparent rounded-md font-semibold text-xs text-white dark:text-ink-900 uppercase tracking-widest hover:bg-ink-700 dark:hover:bg-brass-300 focus:outline-none focus:ring-2 focus:ring-leather-400 focus:ring-offset-2 dark:focus:ring-offset-ink-800 transition shrink-0">
                        {{ __('ダウンロード') }}
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
