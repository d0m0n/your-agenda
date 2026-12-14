<x-guest-layout :title="__('メールアドレスの確認')">
    <div class="mb-8">
        <h1 class="font-serif text-2xl font-semibold text-ink-800 dark:text-paper-100">{{ __('メールアドレスの確認') }}</h1>
        <p class="mt-2 text-sm leading-relaxed text-ink-500 dark:text-ink-200">
            {{ __('ご登録ありがとうございます。お送りしたメールのリンクを開いて、メールアドレスの確認を完了してください。メールが届かない場合は、もう一度お送りします。') }}
        </p>
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-4 font-medium text-sm text-green-700 dark:text-green-400">
            {{ __('確認用のリンクを、ご登録のメールアドレスにあらためてお送りしました。') }}
        </div>
    @endif

    <div class="space-y-4">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf

            <x-primary-button class="w-full justify-center py-2.5">
                {{ __('確認メールを再送する') }}
            </x-primary-button>
        </form>

        <form method="POST" action="{{ route('logout') }}" class="text-center">
            @csrf

            <button type="submit" class="text-sm text-leather-500 dark:text-leather-100 hover:underline rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-leather-400 dark:focus:ring-offset-ink-900">
                {{ __('ログアウト') }}
            </button>
        </form>
    </div>
</x-guest-layout>
