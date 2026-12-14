{{-- メンバー管理まわり(メンバー・役職・部署)の画面切り替えタブ。一般ユーザーのみ表示する。 --}}
@can('manage')
    <x-sub-nav :label="__('メンバー管理')" :items="[
        ['label' => __('メンバー'), 'href' => route('members.index'), 'active' => request()->routeIs('members.*')],
        ['label' => __('役職'), 'href' => route('positions.index'), 'active' => request()->routeIs('positions.*')],
        ['label' => __('部署'), 'href' => route('departments.index'), 'active' => request()->routeIs('departments.*')],
    ]" />
@endcan
