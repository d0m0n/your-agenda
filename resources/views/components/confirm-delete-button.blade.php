@props([
    'id',
    'action',
    'title' => '削除の確認',
    'message',
    'confirmLabel' => '削除する',
    'method' => 'DELETE',
])

<button type="button" x-data x-on:click.prevent="$dispatch('open-modal', '{{ $id }}')"
    {{ $attributes->merge(['class' => 'text-red-600 dark:text-red-400 hover:underline']) }}>
    {{ $slot }}
</button>

<x-confirm-delete-modal :id="$id" :action="$action" :title="$title" :message="$message" :confirm-label="$confirmLabel" :method="$method" />
