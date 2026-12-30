<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        @include('partials.head')
        <style>
            .uranium-app-bg {
                background-image:
                    radial-gradient(ellipse 60% 40% at 50% -10%, rgba(163, 230, 53, 0.12), transparent 70%),
                    linear-gradient(rgba(163, 230, 53, 0.025) 1px, transparent 1px),
                    linear-gradient(90deg, rgba(163, 230, 53, 0.025) 1px, transparent 1px);
                background-size: 100% 100%, 32px 32px, 32px 32px;
            }
        </style>
    </head>
    <body class="min-h-screen bg-white dark:bg-zinc-950 dark:text-zinc-100">
        <flux:header container class="border-b border-zinc-200 bg-zinc-50 dark:border-lime-400/10 dark:bg-zinc-950">
            <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" />

            <a href="{{ route('dashboard') }}" class="ml-2 mr-5 flex items-center space-x-2 lg:ml-0" wire:navigate>
                <x-app-logo class="size-8" href="#"></x-app-logo>
            </a>

            <flux:navbar class="-mb-px max-lg:hidden">
                <flux:navbar.item icon="home" href="{{ route('dashboard') }}" :current="request()->routeIs('dashboard')" wire:navigate>
                    Dashboard
                </flux:navbar.item>
                <flux:navbar.item icon="clipboard-document-list" href="{{ route('dose-logs.index') }}" :current="request()->routeIs('dose-logs.*')" wire:navigate>
                    Logbook Dosis
                </flux:navbar.item>
                @if (auth()->user()->isPpr())
                    <flux:navbar.item icon="users" href="{{ route('staff.index') }}" :current="request()->routeIs('staff.*')" wire:navigate>
                        Manajemen Pengguna
                    </flux:navbar.item>
                @endif
            </flux:navbar>

            <flux:spacer />

            <flux:dropdown position="top" align="end">
                <flux:profile
                    class="cursor-pointer"
                    :initials="auth()->user()->initials()"
                />

                <flux:menu>
                    <flux:menu.radio.group>
                        <div class="p-0 text-sm font-normal">
                            <div class="flex items-center gap-2 px-1 py-1.5 text-left text-sm">
                                <span class="relative flex h-8 w-8 shrink-0 overflow-hidden rounded-lg">
                                    <span
                                        class="flex h-full w-full items-center justify-center rounded-lg bg-lime-400/15 text-lime-700 dark:bg-lime-400/15 dark:text-lime-300"
                                    >
                                        {{ auth()->user()->initials() }}
                                    </span>
                                </span>

                                <div class="grid flex-1 text-left text-sm leading-tight">
                                    <span class="truncate font-semibold">{{ auth()->user()->name }}</span>
                                    <span class="truncate text-xs">{{ auth()->user()->email }}</span>
                                </div>
                            </div>
                        </div>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <flux:menu.radio.group>
                        <flux:menu.item href="/settings/profile" icon="cog" wire:navigate>Pengaturan</flux:menu.item>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                        @csrf
                        <flux:menu.item as="button" type="submit" icon="arrow-right-start-on-rectangle" class="w-full">
                            Keluar
                        </flux:menu.item>
                    </form>
                </flux:menu>
            </flux:dropdown>
        </flux:header>

        <!-- Mobile Menu -->
        <flux:sidebar stashable sticky class="lg:hidden border-r border-zinc-200 bg-zinc-50 dark:border-lime-400/10 dark:bg-zinc-950">
            <flux:sidebar.toggle class="lg:hidden" icon="x-mark" />

            <a href="{{ route('dashboard') }}" class="ml-1 flex items-center space-x-2" wire:navigate>
                <x-app-logo class="size-8" href="#"></x-app-logo>
            </a>

            <flux:navlist variant="outline">
                <flux:navlist.group heading="Menu">
                    <flux:navlist.item icon="home" href="{{ route('dashboard') }}" :current="request()->routeIs('dashboard')" wire:navigate>
                        Dashboard
                    </flux:navlist.item>
                    <flux:navlist.item icon="clipboard-document-list" href="{{ route('dose-logs.index') }}" :current="request()->routeIs('dose-logs.*')" wire:navigate>
                        Logbook Dosis
                    </flux:navlist.item>
                    @if (auth()->user()->isPpr())
                        <flux:navlist.item icon="users" href="{{ route('staff.index') }}" :current="request()->routeIs('staff.*')" wire:navigate>
                            Manajemen Pengguna
                        </flux:navlist.item>
                    @endif
                </flux:navlist.group>
            </flux:navlist>
        </flux:sidebar>

        {{ $slot }}

        @fluxScripts
    </body>
</html>
