<x-app-layout>
    <x-slot name="header">
        <h2 class="font-serif text-xl font-semibold text-ink-800 dark:text-paper-100 leading-tight">
            {{ __('部署編集') }}
        </h2>
    </x-slot>

    <div class="py-6 sm:py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-paper-50 dark:bg-ink-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('departments.update', $department) }}" class="space-y-6">
                    @csrf
                    @method('PUT')

                    @include('departments._form', ['department' => $department])

                    <div class="flex items-center justify-end gap-4">
                        <a href="{{ route('departments.index') }}" class="text-sm text-ink-600 dark:text-ink-200 hover:underline">{{ __('キャンセル') }}</a>
                        <x-primary-button>{{ __('更新') }}</x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
