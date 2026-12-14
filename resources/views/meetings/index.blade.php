<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-serif text-xl font-semibold text-ink-800 dark:text-paper-100 leading-tight">
                {{ __('会議一覧') }}
            </h2>
            @can('manage')
                <a href="{{ route('meetings.create') }}" class="inline-flex items-center px-4 py-2 bg-ink-800 dark:bg-brass-400 border border-transparent rounded-md font-semibold text-xs text-white dark:text-ink-900 uppercase tracking-widest hover:bg-ink-700 dark:hover:bg-brass-300 focus:outline-none focus:ring-2 focus:ring-leather-400 focus:ring-offset-2 dark:focus:ring-offset-ink-800 transition">
                    {{ __('新規登録') }}
                </a>
            @endcan
        </div>
    </x-slot>

    @php
        $sortUrl = function (string $column) use ($sort, $direction) {
            $newDirection = ($sort === $column && $direction === 'asc') ? 'desc' : 'asc';

            return request()->fullUrlWithQuery(['sort' => $column, 'direction' => $newDirection]);
        };
        $sortIcon = function (string $column) use ($sort, $direction) {
            if ($sort !== $column) {
                return '';
            }

            return $direction === 'asc' ? ' ▲' : ' ▼';
        };
    @endphp

    <div class="py-6 sm:py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- スマホ幅では表の見出しを隠すため、並び替えはこのバーから行う --}}
            <div class="md:hidden flex flex-wrap items-center gap-x-4 gap-y-1 px-4 text-sm">
                <span class="text-ink-500 dark:text-ink-200">{{ __('並び替え') }}</span>
                @foreach (['held_at' => __('開催日時'), 'name' => __('会議名'), 'location' => __('開催場所')] as $column => $label)
                    <a href="{{ $sortUrl($column) }}"
                        @class([
                            'py-1',
                            'font-medium text-ink-800 dark:text-paper-100 underline underline-offset-4 decoration-leather-400' => $sort === $column,
                            'text-ink-600 dark:text-ink-100' => $sort !== $column,
                        ])>{{ $label }}{{ $sortIcon($column) }}</a>
                @endforeach
            </div>

            {{-- md以上は表、スマホ幅は各行を縦積みのカード状に組み替える(同じマークアップを使い回す) --}}
            <div class="bg-paper-50 dark:bg-ink-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="md:overflow-x-auto">
                    <table class="block md:table min-w-full divide-y divide-paper-200 dark:divide-ink-700">
                        <thead class="hidden md:table-header-group bg-paper-200 dark:bg-ink-700">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-ink-500 dark:text-ink-200 uppercase tracking-wider">
                                    <a href="{{ $sortUrl('name') }}" class="hover:text-ink-600 dark:hover:text-paper-100">{{ __('会議名') }}{{ $sortIcon('name') }}</a>
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-ink-500 dark:text-ink-200 uppercase tracking-wider">
                                    <a href="{{ $sortUrl('held_at') }}" class="hover:text-ink-600 dark:hover:text-paper-100">{{ __('開催日時') }}{{ $sortIcon('held_at') }}</a>
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-ink-500 dark:text-ink-200 uppercase tracking-wider">
                                    <a href="{{ $sortUrl('location') }}" class="hover:text-ink-600 dark:hover:text-paper-100">{{ __('開催場所') }}{{ $sortIcon('location') }}</a>
                                </th>
                                <th class="px-6 py-3"></th>
                            </tr>
                        </thead>
                        <tbody class="block md:table-row-group bg-paper-50 dark:bg-ink-800 divide-y divide-paper-200 dark:divide-ink-700">
                            @forelse ($meetings as $meeting)
                                <tr x-data x-on:click="window.location = '{{ route('meetings.show', $meeting) }}'" class="relative block md:table-row px-4 py-3 md:p-0 cursor-pointer hover:bg-paper-200/40 dark:hover:bg-ink-700/50 transition-colors">
                                    <td class="block md:table-cell pr-36 md:px-6 md:py-3 md:whitespace-nowrap text-base md:text-sm font-medium md:font-normal text-ink-800 dark:text-paper-100">{{ $meeting->name }}</td>
                                    <td class="block md:table-cell mt-1 md:mt-0 md:px-6 md:py-3 md:whitespace-nowrap text-sm text-ink-500 dark:text-ink-200">{{ $meeting->scheduleLabel() }}</td>
                                    <td class="block md:table-cell md:px-6 md:py-3 md:whitespace-nowrap text-sm text-ink-500 dark:text-ink-200">{{ $meeting->location }}</td>
                                    <td class="absolute top-2 right-2 md:static md:table-cell md:px-4 md:py-2 whitespace-nowrap text-right text-sm" x-on:click.stop>
                                        @can('manage')
                                            <div class="inline-flex items-center gap-1" x-data="rowMenu">
                                                <a href="{{ route('meetings.agenda', $meeting) }}" class="inline-flex items-center px-3 py-1.5 rounded-md text-leather-500 dark:text-leather-200 hover:bg-paper-200/70 dark:hover:bg-ink-700 focus:outline-none focus:ring-2 focus:ring-leather-400">{{ __('次第編集') }}</a>
                                                <button type="button" x-ref="trigger" x-on:click="toggle()"
                                                    aria-haspopup="menu" x-bind:aria-expanded="open"
                                                    aria-label="{{ __(':name のその他の操作', ['name' => $meeting->name]) }}"
                                                    class="p-1.5 rounded-md text-ink-500 dark:text-ink-200 hover:text-ink-700 dark:hover:text-paper-100 hover:bg-paper-200/70 dark:hover:bg-ink-700 focus:outline-none focus:ring-2 focus:ring-leather-400">
                                                    <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><circle cx="4" cy="10" r="1.5" /><circle cx="10" cy="10" r="1.5" /><circle cx="16" cy="10" r="1.5" /></svg>
                                                </button>

                                                <template x-teleport="body">
                                                    <div x-show="open" x-ref="menu" x-cloak role="menu"
                                                        x-on:click.outside="closeIfOutside($event)"
                                                        x-on:keydown.escape.window="close()"
                                                        x-bind:style="position"
                                                        x-transition.opacity.duration.100ms
                                                        class="fixed z-50 w-48 py-1 rounded-md shadow-lg bg-white dark:bg-ink-800 ring-1 ring-ink-100 dark:ring-ink-600 text-left">
                                                        <x-dropdown-link role="menuitem" :href="route('meetings.edit', $meeting)">{{ __('会議情報を編集') }}</x-dropdown-link>
                                                        <x-dropdown-link role="menuitem" :href="route('meetings.invitation.edit', $meeting)">{{ __('案内文を作成') }}</x-dropdown-link>
                                                        <x-dropdown-link role="menuitem" :href="route('meetings.export', $meeting)">{{ __('ダウンロード') }}</x-dropdown-link>
                                                        <div class="my-1 border-t border-ink-100 dark:border-ink-700"></div>
                                                        <button type="button" role="menuitem"
                                                            x-on:click="close(); $dispatch('open-modal', 'delete-meeting-{{ $meeting->id }}')"
                                                            class="block w-full px-4 py-2 text-start text-sm leading-5 text-red-600 dark:text-red-400 hover:bg-ink-50 dark:hover:bg-ink-700 focus:outline-none focus:bg-ink-50 dark:focus:bg-ink-700">
                                                            {{ __('削除') }}
                                                        </button>
                                                    </div>
                                                </template>
                                            </div>

                                            <x-confirm-delete-modal
                                                :id="'delete-meeting-'.$meeting->id"
                                                :action="route('meetings.destroy', $meeting)"
                                                :message="__('「:name」を削除しますか?(次第も削除されます)', ['name' => $meeting->name])" />
                                        @endcan
                                    </td>
                                </tr>
                            @empty
                                <tr class="block md:table-row">
                                    <td colspan="4" class="block md:table-cell px-6 py-4 text-center text-sm text-ink-500 dark:text-ink-200">{{ __('登録されている会議はありません。') }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div>
                {{ $meetings->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
