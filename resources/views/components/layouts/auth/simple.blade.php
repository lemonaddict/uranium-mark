<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        @include('partials.head')
        <style>
            .uranium-glow { box-shadow: 0 0 0 1px rgba(163, 230, 53, 0.15), 0 0 40px rgba(163, 230, 53, 0.08); }
            .grid-bg {
                background-image:
                    linear-gradient(rgba(163, 230, 53, 0.06) 1px, transparent 1px),
                    linear-gradient(90deg, rgba(163, 230, 53, 0.06) 1px, transparent 1px);
                background-size: 32px 32px;
            }
        </style>
    </head>
    <body class="min-h-screen bg-zinc-950 font-sans text-zinc-100 antialiased">
        <div class="relative flex min-h-svh flex-col items-center justify-center gap-6 overflow-hidden p-6 md:p-10">
            <div class="pointer-events-none absolute inset-0 grid-bg"></div>
            <div class="pointer-events-none absolute -top-24 left-1/2 h-72 w-[40rem] -translate-x-1/2 rounded-full bg-lime-400/15 blur-3xl"></div>
            <div class="pointer-events-none absolute bottom-0 left-0 h-72 w-72 rounded-full bg-lime-500/10 blur-3xl"></div>

            <div class="relative flex w-full max-w-sm flex-col gap-6">
                <a href="{{ route('home') }}" class="flex flex-col items-center gap-3 font-medium" wire:navigate>
                    <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-lime-400 text-zinc-950 shadow-lg shadow-lime-500/20">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-7">
                            <path d="M12 2a10 10 0 1 0 10 10A10.011 10.011 0 0 0 12 2Zm0 3a2 2 0 1 1-2 2 2 2 0 0 1 2-2Zm-5.66 9.66a2 2 0 1 1 2-2 2 2 0 0 1-2 2Zm9.32 4.68a2 2 0 1 1 2-2 2 2 0 0 1-2 2ZM12 13.5a1.5 1.5 0 1 1 1.5-1.5 1.5 1.5 0 0 1-1.5 1.5Z"/>
                            <path d="M12 7.25A4.75 4.75 0 0 0 7.25 12h1.5A3.25 3.25 0 0 1 12 8.75Zm3.96 1.29-1.06 1.06A3.23 3.23 0 0 1 15.75 12h1.5a4.73 4.73 0 0 0-1.29-3.46ZM7.25 12a4.73 4.73 0 0 0 1.29 3.46l1.06-1.06A3.23 3.23 0 0 1 8.75 12Zm6.21 3.16-1.06 1.06a4.73 4.73 0 0 0 6.06-1.76h-1.72a3.24 3.24 0 0 1-3.28.7Z" opacity=".55"/>
                        </svg>
                    </span>
                    <div class="text-center leading-tight">
                        <p class="text-base font-semibold tracking-wide text-white">RadSafe Logbook</p>
                        <p class="mt-0.5 text-[11px] tracking-[0.2em] text-lime-400/80 uppercase">Radiation Safety</p>
                    </div>
                </a>

                <div class="uranium-glow rounded-2xl border border-zinc-800/80 bg-zinc-900/70 p-6 backdrop-blur">
                    <div class="flex flex-col gap-6">
                        {{ $slot }}
                    </div>
                </div>

                <p class="text-center text-xs text-zinc-500">
                    &copy; {{ now()->year }} RadSafe Logbook
                </p>
            </div>
        </div>
        @fluxScripts
    </body>
</html>
