<div x-show="uploading" x-cloak class="mt-2">
    <div class="w-full bg-ink-100 dark:bg-ink-700 rounded-full h-2 overflow-hidden">
        <div class="bg-leather-400 h-2 rounded-full transition-all duration-150" :style="`width: ${percent}%`"></div>
    </div>
    <p class="mt-1 text-xs text-ink-400 dark:text-ink-200" x-text="`アップロード中… ${percent}%`"></p>
</div>
