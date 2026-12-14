<x-guest-layout :title="__('パスワードの確認')">
    <div class="mb-8">
        <h1 class="font-serif text-2xl font-semibold text-ink-800 dark:text-paper-100">{{ __('パスワードの確認') }}</h1>
        <p class="mt-2 text-sm leading-relaxed text-ink-500 dark:text-ink-200">
            {{ __('大切な設定を変更するため、続ける前にもう一度パスワードを入力してください。') }}
        </p>
    </div>

    <form method="POST" action="{{ route('password.confirm') }}" class="space-y-5">
        @csrf

        <!-- Password -->
        <div>
            <x-input-label for="password" :value="__('パスワード')" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autofocus autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <x-primary-button class="w-full justify-center py-2.5">
            {{ __('確認する') }}
        </x-primary-button>
    </form>
</x-guest-layout>
