<x-app-layout>
    <x-slot name="header">
        <h2 class="font-serif text-xl font-semibold text-ink-800 dark:text-paper-100 leading-tight">
            {{ __('議案ファイルアップロード') }}
        </h2>
    </x-slot>

    <div class="py-6 sm:py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-paper-50 dark:bg-ink-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('sites.store') }}" enctype="multipart/form-data" class="space-y-6"
                    x-data="uploadProgress()" @submit.prevent="submitViaXhr">
                    @csrf

                    <div>
                        <x-input-label for="title" :value="__('タイトル')" />
                        <x-text-input id="title" name="title" type="text" class="mt-1 block w-full" :value="old('title')" required autofocus />
                        <x-input-error :messages="$errors->get('title')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="zip_file" :value="__('議案ファイル(Zip / PDF / 画像)')" />
                        <input id="zip_file" name="zip_file" type="file" accept=".zip,.pdf,.jpg,.jpeg,.png,.gif,.webp" required
                            class="mt-1 block w-full text-sm text-ink-800 dark:text-paper-100 border border-ink-200 dark:border-ink-600 rounded-md cursor-pointer file:mr-3 file:px-3 file:py-1.5 file:border-0 file:rounded-l-md file:bg-ink-50 file:text-ink-600 hover:file:bg-ink-100 dark:file:bg-ink-700 dark:file:text-paper-100 dark:hover:file:bg-ink-600 focus:outline-none" />
                        <p class="mt-2 text-xs text-ink-500 dark:text-ink-200">
                            {{ __('Zipの場合はgian.htmをZip直下、もしくは1階層下のフォルダに配置してください。PDF・画像はファイル名を問わずそのまま公開できます。サイズは200MBまでです。') }}
                        </p>
                        <x-input-error :messages="$errors->get('zip_file')" class="mt-2" />
                        <x-upload-progress-bar />
                    </div>

                    <div class="flex items-center justify-end gap-4">
                        <a href="{{ route('sites.index') }}" class="text-sm text-ink-600 dark:text-ink-200 hover:underline">{{ __('キャンセル') }}</a>
                        <x-primary-button class="disabled:opacity-50 disabled:cursor-not-allowed" x-bind:disabled="uploading">
                            <span x-show="!uploading">{{ __('アップロード') }}</span>
                            <span x-show="uploading" x-cloak>{{ __('アップロード中…') }}</span>
                        </x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
