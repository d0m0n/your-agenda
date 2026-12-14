{{--
    ページ見出し(x-slot name="header")の下端に置く、関連画面どうしを行き来するタブ。
    items: [['label' => '...', 'href' => '...', 'active' => bool], ...]
    狭い画面では横スクロールで全タブに届くようにしている。
--}}
@props(['items', 'label' => null])

<nav {{ $attributes->merge(['class' => 'print-hidden -mb-3 mt-3 -mx-4 sm:mx-0 overflow-x-auto']) }}
    @if ($label) aria-label="{{ $label }}" @endif>
    <ul class="flex gap-6 px-4 sm:px-0 whitespace-nowrap text-sm">
        @foreach ($items as $item)
            <li>
                <a href="{{ $item['href'] }}"
                    @if ($item['active']) aria-current="page" @endif
                    class="inline-block pb-3 border-b-2 transition-colors {{ $item['active']
                        ? 'border-leather-400 text-ink-800 dark:text-paper-100 font-medium'
                        : 'border-transparent text-ink-500 dark:text-ink-200 hover:text-ink-700 dark:hover:text-paper-100 hover:border-ink-200 dark:hover:border-ink-600' }}">
                    {{ $item['label'] }}
                </a>
            </li>
        @endforeach
    </ul>
</nav>
