{{--
    会議まわりの画面(次第・次第編集・会議情報・案内文・議事録)共通の見出し。
    会議名と開催日時を常に同じ位置に出し、画面の切り替えは下端のタブで行う
    (以前は画面ごとにヘッダー右側のリンクの並びがばらばらだった)。
    <x-slot name="actions"> で画面固有の操作(印刷・共有など)を右側に出せる。
--}}
@props(['meeting'])

@php
    $tabs = [
        ['label' => __('次第'), 'href' => route('meetings.show', $meeting), 'active' => request()->routeIs('meetings.show')],
    ];

    if (auth()->user()->can('manage')) {
        $tabs[] = ['label' => __('次第編集'), 'href' => route('meetings.agenda', $meeting), 'active' => request()->routeIs('meetings.agenda')];
        $tabs[] = ['label' => __('会議情報'), 'href' => route('meetings.edit', $meeting), 'active' => request()->routeIs('meetings.edit')];
        $tabs[] = ['label' => __('案内文'), 'href' => route('meetings.invitation.edit', $meeting), 'active' => request()->routeIs('meetings.invitation.*')];

        if (auth()->user()->can('plus')) {
            $tabs[] = ['label' => __('議事録'), 'href' => route('meetings.minutes.edit', $meeting), 'active' => request()->routeIs('meetings.minutes.*')];
        }
    }
@endphp

<a href="{{ route('meetings.index') }}" class="print-hidden inline-flex items-center gap-1 text-xs text-ink-500 dark:text-ink-200 hover:text-ink-700 dark:hover:text-paper-100">
    <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
        <path fill-rule="evenodd" d="M12.7 5.3a1 1 0 010 1.4L9.4 10l3.3 3.3a1 1 0 01-1.4 1.4l-4-4a1 1 0 010-1.4l4-4a1 1 0 011.4 0z" clip-rule="evenodd" />
    </svg>
    {{ __('会議一覧') }}
</a>

<div class="mt-1 flex flex-wrap items-end justify-between gap-x-6 gap-y-2">
    <div class="min-w-0">
        <h2 class="font-serif text-xl font-semibold text-ink-800 dark:text-paper-100 leading-tight break-words">
            {{ $meeting->name }}
        </h2>
        @if ($meeting->held_at)
            <p class="mt-0.5 text-xs text-ink-500 dark:text-ink-200">
                {{ $meeting->scheduleLabel() }}@if ($meeting->location)・{{ $meeting->location }}@endif
            </p>
        @endif
    </div>
    @isset($actions)
        <div class="print-hidden flex flex-wrap items-center gap-4 text-sm">
            {{ $actions }}
        </div>
    @endisset
</div>

@if (count($tabs) > 1)
    <x-sub-nav :label="__('会議の画面')" :items="$tabs" />
@endif
