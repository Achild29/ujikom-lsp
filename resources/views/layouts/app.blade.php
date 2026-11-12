<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $title ?? config('app.name') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @fluxAppearance
    {{-- @livewireStyles --}}
</head>

<body class="min-h-screen bg-white dark:bg-zinc-800 antialiased">
    <flux:sidebar sticky collapsible="mobile"
        class="bg-zinc-50 dark:bg-zinc-900 border-r border-zinc-200 dark:border-zinc-700">
        <flux:sidebar.header>
            <flux:sidebar.brand href="#" logo="https://fluxui.dev/img/demo/logo.png"
                logo:dark="https://fluxui.dev/img/demo/dark-mode-logo.png" name="Acme Inc." />
            <flux:sidebar.collapse class="lg:hidden" />
        </flux:sidebar.header>
        {{--
        <flux:sidebar.search placeholder="Search..." /> --}}
        <flux:sidebar.nav>
            <flux:sidebar.item icon="home" href="#" :current="Request::routeIs('home')">Home</flux:sidebar.item>
            <flux:sidebar.item icon="academic-cap" href="{{ route('kelas.index') }}"
                :current="Request::routeIs(['kelas.index', 'kelas.create'])">Data Kelas
            </flux:sidebar.item>
            <flux:sidebar.item icon="user-group" href="{{ route('siswa.index') }}"
                :current="Request::RouteIs(['siswa.index', 'siswa.create', 'siswa.edit'])">Data Siswa
            </flux:sidebar.item>
            <flux:sidebar.item icon="calendar" href="#">Cek Pembayaran</flux:sidebar.item>
            <flux:sidebar.item icon="calculator" href="#">Pembayaran</flux:sidebar.item>
            <flux:sidebar.item icon="calendar" href="#">Detail Pembayaran</flux:sidebar.item>
            <flux:sidebar.item icon="users" href="#">Data Petugas</flux:sidebar.item>

        </flux:sidebar.nav>
        <flux:sidebar.spacer />
        <flux:sidebar.nav>
            <flux:sidebar.item icon="cog-6-tooth" href="#">Settings</flux:sidebar.item>
            <flux:sidebar.item icon="information-circle" href="#">Help</flux:sidebar.item>
        </flux:sidebar.nav>
        <flux:dropdown position="top" align="start" class="max-lg:hidden">
            <flux:sidebar.profile avatar="https://fluxui.dev/img/demo/user.png" name="Olivia Martin" />
            <flux:menu>
                <flux:menu.radio.group>
                    <flux:menu.radio checked>Olivia Martin</flux:menu.radio>
                </flux:menu.radio.group>
                <flux:menu.separator />
                <flux:menu.item icon="arrow-right-start-on-rectangle">Logout</flux:menu.item>
            </flux:menu>
        </flux:dropdown>
    </flux:sidebar>
    <flux:header class="lg:hidden">
        <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" />
        <flux:spacer />
        <flux:dropdown position="top" alignt="start">
            <flux:profile avatar="https://fluxui.dev/img/demo/user.png" />
            <flux:menu>
                <flux:menu.radio.group>
                    <flux:menu.radio checked>Olivia Martin</flux:menu.radio>
                    <flux:menu.radio>Truly Delta</flux:menu.radio>
                </flux:menu.radio.group>
                <flux:menu.separator />
                <flux:menu.item icon="arrow-right-start-on-rectangle">Logout</flux:menu.item>
            </flux:menu>
        </flux:dropdown>
    </flux:header>
    <flux:main>
        {{ $slot }}
    </flux:main>
    @fluxScripts
    @livewireScripts
</body>

</html>