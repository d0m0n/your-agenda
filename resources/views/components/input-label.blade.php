@props(['value', 'required' => false])

<label {{ $attributes->merge(['class' => 'block font-medium text-sm text-ink-600 dark:text-ink-100']) }}>
    {{ $value ?? $slot }}
    @if ($required)
        <span class="text-red-600 dark:text-red-400">*</span>
    @endif
</label>
