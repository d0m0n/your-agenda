{{--
    ドラッグ&ドロップにも対応したファイル選択欄。中身は通常の<input type="file">
    なので、フォーム送信・バリデーション・uploadProgress(XHR送信)はそのまま機能する。
    title-target にタイトル入力欄のidを渡すと、そこが空欄のときに限り
    選択したファイル名(拡張子なし)を自動で入れる。
--}}
@props([
    'name',
    'id' => null,
    'accept' => null,
    'required' => false,
    'titleTarget' => null,
    'hint' => null,
])

<div x-data="fileDrop(@js($titleTarget))" {{ $attributes->only('class') }}>
    <label
        @dragover.prevent="dragging = true"
        @dragleave.prevent="dragging = false"
        @drop.prevent="drop($event)"
        :class="dragging
            ? 'border-leather-400 bg-leather-50 dark:bg-ink-700'
            : 'border-ink-200 dark:border-ink-600 hover:border-leather-300 dark:hover:border-leather-400'"
        class="flex flex-col items-center justify-center gap-1 rounded-md border-2 border-dashed px-4 py-4 text-center cursor-pointer transition">
        <input type="file" x-ref="input" name="{{ $name }}" @if ($id) id="{{ $id }}" @endif
            @if ($accept) accept="{{ $accept }}" @endif @required($required)
            @change="changed()" class="sr-only" />
        <svg class="h-6 w-6 text-ink-500 dark:text-ink-200" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M12 16V4m0 0l-4 4m4-4l4 4" />
            <path d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2" />
        </svg>
        <span x-show="!fileName" class="text-sm text-ink-600 dark:text-ink-200">
            {{ __('ここにファイルをドロップ') }}<span class="text-ink-500 dark:text-ink-200"> {{ __('または') }} </span><span class="text-leather-500 dark:text-leather-200 underline">{{ __('クリックして選択') }}</span>
        </span>
        <span x-show="fileName" x-cloak class="text-sm font-medium text-ink-800 dark:text-paper-100 break-all" x-text="fileName"></span>
        @if ($hint)
            <span class="text-xs text-ink-500 dark:text-ink-200">{{ $hint }}</span>
        @endif
    </label>
</div>
