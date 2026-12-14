<section>
    <header>
        <h2 class="text-lg font-medium text-ink-800 dark:text-paper-100">
            {{ __('プロフィール情報') }}
        </h2>

        <p class="mt-1 text-sm text-ink-500 dark:text-ink-200">
            {{ __('アカウントのプロフィール情報とメールアドレスを更新します。') }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        <div>
            <x-input-label for="name" :value="__('氏名')" />
            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $user->name)" required autofocus autocomplete="name" />
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <div>
            <x-input-label for="email" :value="__('メールアドレス')" />
            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $user->email)" required autocomplete="username" />
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div>
                    <p class="text-sm mt-2 text-ink-700 dark:text-paper-100">
                        {{ __('メールアドレスが未認証です。') }}

                        <button form="send-verification" class="underline text-sm text-ink-500 dark:text-ink-200 hover:text-ink-800 dark:hover:text-paper-100 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-leather-400 dark:focus:ring-offset-ink-800">
                            {{ __('確認メールを再送信する') }}
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 font-medium text-sm text-green-600 dark:text-green-400">
                            {{ __('確認用のリンクをメールアドレス宛てに再送信しました。') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="flex items-center gap-4">
            <x-primary-button>{{ __('保存') }}</x-primary-button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-ink-500 dark:text-ink-200"
                >{{ __('保存しました。') }}</p>
            @endif
        </div>
    </form>
</section>
