<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-serif text-xl font-semibold text-ink-800 dark:text-paper-100 leading-tight">
                {{ __('オブザーブユーザー管理') }}
            </h2>
            <a href="{{ route('observers.create') }}" class="inline-flex items-center px-4 py-2 bg-ink-800 dark:bg-brass-400 border border-transparent rounded-md font-semibold text-xs text-white dark:text-ink-900 uppercase tracking-widest hover:bg-ink-700 dark:hover:bg-brass-300 focus:outline-none focus:ring-2 focus:ring-leather-400 focus:ring-offset-2 dark:focus:ring-offset-ink-800 transition">
                {{ __('新規作成') }}
            </a>
        </div>
    </x-slot>

    <div class="py-6 sm:py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="bg-paper-50 dark:bg-ink-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="md:overflow-x-auto">
                    <table class="block md:table min-w-full divide-y divide-paper-200 dark:divide-ink-700">
                        <thead class="hidden md:table-header-group bg-paper-200 dark:bg-ink-700">
                            <tr class="block md:table-row px-4 py-3 md:p-0">
                                <th class="px-6 py-3 text-left text-xs font-medium text-ink-500 dark:text-ink-200 uppercase tracking-wider">{{ __('氏名') }}</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-ink-500 dark:text-ink-200 uppercase tracking-wider">{{ __('ログインID(メール)') }}</th>
                                <th class="px-6 py-3"></th>
                            </tr>
                        </thead>
                        <tbody class="block md:table-row-group bg-paper-50 dark:bg-ink-800 divide-y divide-paper-200 dark:divide-ink-700">
                            @forelse ($observers as $observer)
                                <tr class="block md:table-row px-4 py-3 md:p-0">
                                    <td class="block md:table-cell md:px-6 md:py-3 md:whitespace-nowrap text-base md:text-sm font-medium md:font-normal text-ink-800 dark:text-paper-100">{{ $observer->name }}</td>
                                    <td class="block md:table-cell md:px-6 md:py-3 md:whitespace-nowrap text-sm text-ink-500 dark:text-ink-200 break-all">{{ $observer->email }}</td>
                                    <td class="block md:table-cell mt-2 md:mt-0 md:px-6 md:py-3 md:whitespace-nowrap text-left md:text-right text-sm space-x-3">
                                        <a href="{{ route('observers.edit', $observer) }}" class="text-leather-500 dark:text-leather-200 hover:underline">{{ __('編集') }}</a>
                                        <x-confirm-delete-button
                                            :id="'delete-observer-'.$observer->id"
                                            :action="route('observers.destroy', $observer)"
                                            :message="__('このオブザーブユーザーを削除しますか?')">
                                            {{ __('削除') }}
                                        </x-confirm-delete-button>
                                    </td>
                                </tr>
                            @empty
                                <tr class="block md:table-row px-4 py-3 md:p-0">
                                    <td colspan="3" class="block md:table-cell px-6 py-4 text-center text-sm text-ink-500 dark:text-ink-200">{{ __('オブザーブユーザーはいません。') }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <a href="{{ route('settings.edit') }}" class="inline-block px-4 sm:px-0 text-sm text-ink-600 dark:text-ink-200 hover:underline">{{ __('基本設定に戻る') }}</a>
        </div>
    </div>
</x-app-layout>
