<x-guest-layout :title="__('無料ではじめる')">
    <div class="mb-8">
        <h1 class="font-serif text-2xl font-semibold text-ink-800 dark:text-paper-100">{{ __('無料ではじめる') }}</h1>
        <p class="mt-2 text-sm leading-relaxed text-ink-500 dark:text-ink-200">
            {{ __(':days日間、すべての機能を無料でお試しいただけます。クレジットカードの登録は不要です。', ['days' => config('billing.trial_days')]) }}
        </p>
    </div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Organization Name -->
        <div>
            <x-input-label for="organization_name" :value="__('組織名')" />
            <x-text-input id="organization_name" class="block mt-1 w-full" type="text" name="organization_name" :value="old('organization_name')" required autofocus autocomplete="organization" placeholder="{{ __('例: 〇〇委員会') }}" />
            <x-input-error :messages="$errors->get('organization_name')" class="mt-2" />
        </div>

        <!-- Name -->
        <div class="mt-4">
            <x-input-label for="name" :value="__('お名前')" />
            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="mt-4">
            <x-input-label for="email" :value="__('メールアドレス')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('パスワード')" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="new-password" aria-describedby="password-hint" />
            <p id="password-hint" class="mt-1 text-xs text-ink-500 dark:text-ink-200">{{ __('8文字以上で入力してください。') }}</p>

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('パスワード(確認)')" />

            <x-text-input id="password_confirmation" class="block mt-1 w-full"
                            type="password"
                            name="password_confirmation" required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <!-- Terms Agreement -->
        <div class="mt-4">
            <label for="terms" class="flex items-start gap-2 text-sm text-ink-600 dark:text-ink-200">
                <input id="terms" type="checkbox" name="terms" value="1" required
                    class="mt-0.5 rounded border-ink-200 dark:border-ink-600 dark:bg-ink-900 text-leather-500 shadow-sm focus:ring-leather-400">
                <span>
                    <a href="{{ route('legal.terms') }}" target="_blank" rel="noopener" class="underline hover:text-ink-800 dark:hover:text-paper-100">{{ __('利用規約') }}</a>
                    と
                    <a href="{{ route('legal.privacy') }}" target="_blank" rel="noopener" class="underline hover:text-ink-800 dark:hover:text-paper-100">{{ __('プライバシーポリシー') }}</a>
                    {{ __('に同意する') }}
                </span>
            </label>
            <x-input-error :messages="$errors->get('terms')" class="mt-2" />
        </div>

        <x-primary-button class="mt-6 w-full justify-center py-2.5">
            {{ __('無料ではじめる') }}
        </x-primary-button>
    </form>

    <p class="mt-6 text-center text-sm text-ink-500 dark:text-ink-200">
        {{ __('すでにアカウントをお持ちの方は') }}
        <a class="text-leather-500 dark:text-leather-100 hover:underline rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-leather-400 dark:focus:ring-offset-ink-900" href="{{ route('login') }}">{{ __('ログイン') }}</a>
    </p>
</x-guest-layout>
