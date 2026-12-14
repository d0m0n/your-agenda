<x-guest-layout :title="__('パスワードの再設定')">
    <div class="mb-8">
        <h1 class="font-serif text-2xl font-semibold text-ink-800 dark:text-paper-100">{{ __('パスワードの再設定') }}</h1>
        <p class="mt-2 text-sm leading-relaxed text-ink-500 dark:text-ink-200">
            {{ __('ご登録のメールアドレスを入力してください。パスワードを再設定するためのリンクをお送りします。') }}
        </p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('メールアドレス')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <x-primary-button class="w-full justify-center py-2.5">
            {{ __('再設定用のリンクを送る') }}
        </x-primary-button>
    </form>

    <p class="mt-6 text-center text-sm">
        <a href="{{ route('login') }}" class="text-leather-500 dark:text-leather-100 hover:underline rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-leather-400 dark:focus:ring-offset-ink-900">
            {{ __('ログイン画面に戻る') }}
        </a>
    </p>
</x-guest-layout>
