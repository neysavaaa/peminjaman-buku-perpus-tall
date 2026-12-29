
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">

<head>
    @include('partials.head')
</head>

<body class="min-h-screen bg-white dark:bg-zinc-800">

    @php
        $role = auth()->user()?->role;
        $admin = $role === 'admin';
        $staff = in_array($role, ['admin', 'petugas']);

        $isNavbar = ($layout ?? 'sidebar') === 'navbar';

        // Menu berdasarkan role
        $menus = array_filter([
            ['dashboard', 'home', __('navigation.dashboard'), $staff],
            ['categories', 'tag', __('navigation.categories'), $staff],
            ['books', 'book-open', __('navigation.books'), $staff],

            ['users', 'users', __('navigation.users'), $admin],
            ['members', 'user-plus', 'Anggota', $role === 'petugas'],

            ['reports', 'chart-bar', __('navigation.reports'), $admin],
            ['analytics', 'chart-bar', 'Analitik', $admin],
            ['activity-logs', 'clock', __('navigation.activity logs'), $admin],

            ['catalog', 'book-open', __('navigation.catalog'), ! $role || $role === 'member'],
            ['loans', 'clipboard-document-list', __('navigation.loans'), (bool) $role],
            ['login', 'arrow-right-end-on-rectangle', 'Login', ! $role],
        ], fn ($menu) => $menu[3]);

        $homeUrl = auth()->check()
            ? route('dashboard')
            : route('catalog');
    @endphp

    {{-- SIDEBAR --}}
    <flux:sidebar
        collapsible
        class="
            border-e border-zinc-200
            bg-zinc-50
            dark:border-zinc-700
            dark:bg-zinc-900
            {{ $isNavbar ? 'lg:!hidden' : '' }}
        "
    >

        {{-- Sidebar Header --}}
        <flux:sidebar.header>

            <x-app-logo
                :sidebar="true"
                :href="$homeUrl"
            />

            <flux:sidebar.collapse
                class="in-data-flux-sidebar-on-desktop:not-in-data-flux-sidebar-collapsed-desktop:-mr-2"
            />

        </flux:sidebar.header>

        {{-- Navigation --}}
        <flux:sidebar.nav>

            {{-- Language Switcher --}}
            <div class="mb-4">
                <livewire:language-switcher />
            </div>

            {{-- Menu --}}
            @foreach ($menus as [$route, $icon, $label])
                <flux:sidebar.item
                    :icon="$icon"
                    :href="route($route)"
                    :current="request()->routeIs($route)"
                    wire:navigate
                    class="{{ $loop->first ? 'mb-3' : '' }}"
                >
                    {{ $label }}
                </flux:sidebar.item>
            @endforeach

        </flux:sidebar.nav>

        <flux:spacer />

        {{-- User Menu --}}
        @auth
            <x-desktop-user-menu
                class="hidden lg:block"
                :name="auth()->user()->name"
            />
        @endauth

    </flux:sidebar>


    {{-- HEADER / NAVBAR --}}
    <flux:header
        class="
            border-b border-zinc-200
            dark:border-zinc-700
            {{ $isNavbar ? '' : 'lg:!hidden' }}
        "
    >

        {{-- Mobile Sidebar Toggle --}}
        <flux:sidebar.toggle
            class="lg:hidden"
            icon="bars-2"
            inset="left"
        />

        @if ($isNavbar)

            {{-- Logo --}}
            <div class="flex items-center gap-2 max-lg:hidden">
                <x-app-logo :href="$homeUrl" />
            </div>

            {{-- Navbar Menu --}}
            <flux:navbar class="max-lg:hidden">

                @foreach ($menus as [$route, $icon, $label])
                    <flux:navbar.item
                        :icon="$icon"
                        :href="route($route)"
                        :current="request()->routeIs($route)"
                        wire:navigate
                    >
                        {{ $label }}
                    </flux:navbar.item>
                @endforeach

            </flux:navbar>

        @endif

        <flux:spacer />

        {{-- Language Switcher Navbar --}}
        @if ($isNavbar)
            <div class="max-lg:hidden">
                <livewire:language-switcher key="language-navbar" />
            </div>
        @endif

        {{-- Profile Dropdown --}}
        @auth
            <flux:dropdown position="bottom" align="end">

                <flux:profile
                    :initials="auth()->user()->initials()"
                    icon-trailing="chevron-down"
                />

                <flux:menu>

                    <div class="px-2 py-1.5">
                        <flux:heading class="truncate">
                            {{ auth()->user()->name }}
                        </flux:heading>

                        <flux:text class="truncate">
                            {{ auth()->user()->email }}
                        </flux:text>
                    </div>

                    <flux:menu.separator />

                    <flux:menu.item
                        :href="route('profile.edit')"
                        icon="cog"
                        wire:navigate
                    >
                        {{ __('navigation.settings') }}
                    </flux:menu.item>

                    <flux:menu.separator />

                    <form
                        method="POST"
                        action="{{ route('logout') }}"
                        class="w-full"
                    >
                        @csrf

                        <flux:menu.item
                            as="button"
                            type="submit"
                            icon="arrow-right-start-on-rectangle"
                            class="w-full cursor-pointer"
                            data-test="logout-button"
                        >
                            {{ __('navigation.logout') }}
                        </flux:menu.item>
                    </form>

                </flux:menu>

            </flux:dropdown>
        @endauth

    </flux:header>


    {{-- MAIN CONTENT --}}
    {{ $slot }}


    {{-- TOAST --}}
    @persist('toast')
        <flux:toast.group>
            <flux:toast />
        </flux:toast.group>
    @endpersist

    @fluxScripts

</body>
</html>
