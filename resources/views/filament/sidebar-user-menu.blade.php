@php
    $user = filament()->auth()->user();
@endphp

@if ($user)
    <div class="jc-sidebar-user">
        <x-filament::dropdown placement="top-start" teleport width="xs">
            <x-slot name="trigger">
                <button
                    type="button"
                    class="jc-sidebar-user-trigger"
                    aria-label="{{ __('filament-panels::layout.actions.open_user_menu.label') }}"
                >
                    <x-filament-panels::avatar.user :user="$user" loading="lazy" />

                    <span class="jc-sidebar-user-info">
                        <span class="jc-sidebar-user-name">{{ filament()->getUserName($user) }}</span>
                        <span class="jc-sidebar-user-email">{{ $user->email }}</span>
                    </span>

                    <x-filament::icon icon="heroicon-m-chevron-up-down" class="jc-sidebar-user-chevron" />
                </button>
            </x-slot>

            <x-filament::dropdown.header icon="heroicon-m-user-circle">
                {{ filament()->getUserName($user) }}
            </x-filament::dropdown.header>

            @if (filament()->hasDarkMode() && (! filament()->hasDarkModeForced()))
                <x-filament::dropdown.list>
                    <x-filament-panels::theme-switcher />
                </x-filament::dropdown.list>
            @endif

            <x-filament::dropdown.list>
                <x-filament::dropdown.list.item
                    tag="form"
                    :action="filament()->getLogoutUrl()"
                    method="post"
                    icon="heroicon-m-arrow-left-on-rectangle"
                    color="danger"
                >
                    Sair
                </x-filament::dropdown.list.item>
            </x-filament::dropdown.list>
        </x-filament::dropdown>
    </div>
@endif
