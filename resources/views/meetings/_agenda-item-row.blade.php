@php
    $nested = $nested ?? false;
    $linkTitle = $item->site->title ?? $item->material->title ?? null;
@endphp

@php
    $highlighted = session('highlightAgendaItem') === $item->id;
@endphp

<div x-data="{ editing: false }" id="agenda-item-{{ $item->id }}"
    @if ($highlighted) data-agenda-highlight @endif
    class="border border-ink-100 dark:border-ink-600 rounded-md p-4 scroll-mt-24 {{ $nested ? 'bg-paper-100 dark:bg-ink-900/40' : '' }} {{ $highlighted ? 'agenda-item-highlight' : '' }}">
    {{-- スマホ幅では題名を全幅で見せ、操作ボタンは下の行に回す(横並びだと題名が数文字ずつで折り返すため) --}}
    <div x-show="!editing" class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 sm:gap-4">
        <div class="min-w-0">
            <p class="text-sm font-medium text-ink-800 dark:text-paper-100">{{ $number }}. {{ $item->title }}</p>
            @if ($item->assigneeLabel() || $linkTitle)
                <p class="text-xs text-ink-500 dark:text-ink-200">
                    @if ($item->assigneeLabel())
                        {{ __('担当者') }}: {{ $item->assigneeLabel() }}
                    @endif
                    @if ($linkTitle)
                        @if ($item->assigneeLabel())・@endif
                        <a href="{{ $item->linkUrl() }}" target="_blank" rel="noopener noreferrer" class="text-leather-500 dark:text-leather-200 hover:underline">{{ __('議案') }}: {{ $linkTitle }}</a>
                    @endif
                </p>
            @endif
        </div>
        <div class="flex flex-wrap items-center gap-x-3 gap-y-2 shrink-0">
            <form method="POST" action="{{ route('agenda-items.move-up', [$meeting, $item]) }}">
                @csrf
                <button type="submit" @disabled($isFirst) aria-label="{{ __('上へ移動') }}" class="inline-flex h-8 w-8 items-center justify-center rounded-md border border-ink-100 dark:border-ink-600 text-ink-500 dark:text-ink-200 enabled:hover:text-ink-700 dark:enabled:hover:text-paper-100 enabled:hover:bg-paper-200/60 dark:enabled:hover:bg-ink-700 disabled:opacity-30 disabled:cursor-default">&uarr;</button>
            </form>
            <form method="POST" action="{{ route('agenda-items.move-down', [$meeting, $item]) }}">
                @csrf
                <button type="submit" @disabled($isLast) aria-label="{{ __('下へ移動') }}" class="inline-flex h-8 w-8 items-center justify-center rounded-md border border-ink-100 dark:border-ink-600 text-ink-500 dark:text-ink-200 enabled:hover:text-ink-700 dark:enabled:hover:text-paper-100 enabled:hover:bg-paper-200/60 dark:enabled:hover:bg-ink-700 disabled:opacity-30 disabled:cursor-default">&darr;</button>
            </form>
            @unless ($linkTitle)
                <button type="button" @click="$dispatch('agenda-upload-for', { id: {{ $item->id }} })"
                    class="py-1 text-sm text-leather-500 dark:text-leather-200 hover:underline">{{ __('議案を追加') }}</button>
            @endunless
            <button type="button" @click="editing = true" class="py-1 text-sm text-leather-500 dark:text-leather-200 hover:underline">{{ __('編集') }}</button>
            <x-confirm-delete-button
                :id="'delete-agenda-item-'.$item->id"
                :action="route('agenda-items.destroy', [$meeting, $item])"
                :message="__('この次第を削除しますか?')"
                class="py-1 text-sm">
                {{ __('削除') }}
            </x-confirm-delete-button>
        </div>
    </div>

    <form x-show="editing" method="POST" action="{{ route('agenda-items.update', [$meeting, $item]) }}" class="grid grid-cols-1 sm:grid-cols-3 gap-3 items-end">
        @csrf
        @method('PUT')
        <div class="sm:col-span-3">
            <x-input-label :value="__('議題')" />
            <x-text-input name="title" type="text" class="mt-1 block w-full" value="{{ $item->title }}" required />
        </div>
        <div>
            @include('meetings._assignee-field', ['members' => $members, 'memberId' => $item->member_id, 'assigneeName' => $item->assignee_name])
        </div>
        <div>
            @include('meetings._agenda-link-field', [
                'sites' => $sites, 'materials' => $materials,
                'selected' => $item->site_id ? 'site:'.$item->site_id : ($item->material_id ? 'material:'.$item->material_id : ''),
            ])
        </div>
        <div class="flex gap-3">
            <x-primary-button>{{ __('保存') }}</x-primary-button>
            <x-secondary-button type="button" @click="editing = false">{{ __('キャンセル') }}</x-secondary-button>
        </div>
    </form>
</div>
