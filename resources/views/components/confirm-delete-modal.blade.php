@props([
    'id',
    'action',
    'title' => '削除の確認',
    'message',
    'confirmLabel' => '削除する',
    'method' => 'DELETE',
])

{{--
    削除確認モーダル本体。開くボタンとは別の場所(メニューの中など、
    非表示になる要素の外)に置きたい場合に使う。開くには
    $dispatch('open-modal', id) を送る。ボタンとセットで使う場合は
    x-confirm-delete-button を使う。
--}}
<x-modal :name="$id" max-width="sm">
    <form method="POST" action="{{ $action }}" class="p-6 text-left whitespace-normal">
        @csrf
        @method($method)

        <h2 class="font-serif text-lg font-semibold text-ink-800 dark:text-paper-100">{{ $title }}</h2>
        <p class="mt-2 text-sm text-ink-600 dark:text-ink-200">{{ $message }}</p>

        <div class="mt-6 flex justify-end gap-3">
            <x-secondary-button type="button" x-on:click="$dispatch('close')">
                {{ __('キャンセル') }}
            </x-secondary-button>
            <x-danger-button>
                {{ $confirmLabel }}
            </x-danger-button>
        </div>
    </form>
</x-modal>
