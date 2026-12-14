<x-guest-layout :title="__('ログイン')">
    <div class="mb-8">
        <h1 class="font-serif text-2xl font-semibold text-ink-800 dark:text-paper-100">{{ __('ログイン') }}</h1>
        <p class="mt-1 text-sm text-ink-500 dark:text-ink-200">{{ __('アカウント情報を入力してください。') }}</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('メールアドレス')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div>
            <x-input-label for="password" :value="__('パスワード')" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="flex flex-wrap items-center justify-between gap-x-4 gap-y-2">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded dark:bg-ink-900 border-ink-200 dark:border-ink-600 text-leather-500 shadow-sm focus:ring-leather-400 dark:focus:ring-leather-400 dark:focus:ring-offset-ink-900" name="remember">
                <span class="ms-2 text-sm text-ink-600 dark:text-ink-200">{{ __('ログイン状態を保持する') }}</span>
            </label>

            @if (Route::has('password.request'))
                <a class="text-sm text-leather-500 dark:text-leather-100 hover:underline rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-leather-400 dark:focus:ring-offset-ink-900" href="{{ route('password.request') }}">
                    {{ __('パスワードをお忘れですか?') }}
                </a>
            @endif
        </div>

        <x-primary-button class="w-full justify-center py-2.5">
            {{ __('ログイン') }}
        </x-primary-button>
    </form>

    <div class="mt-8 pt-6 border-t border-paper-200 dark:border-ink-700 text-center">
        <p class="text-sm text-ink-500 dark:text-ink-200">{{ __('はじめてご利用の方') }}</p>
        <a href="{{ route('register') }}" class="mt-2 inline-flex w-full justify-center items-center px-4 py-2.5 rounded-md border border-ink-200 dark:border-ink-600 text-sm font-semibold text-leather-500 dark:text-leather-100 hover:bg-paper-200/60 dark:hover:bg-ink-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-leather-400 dark:focus:ring-offset-ink-900 transition-colors">
            {{ __(':days日間無料ではじめる', ['days' => config('billing.trial_days')]) }}
        </a>
    </div>
</x-guest-layout>
