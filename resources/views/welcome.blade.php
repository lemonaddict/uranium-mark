<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'RadSafe Logbook') }}</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <style>
            .uranium-glow { box-shadow: 0 0 0 1px rgba(163, 230, 53, 0.15), 0 0 40px rgba(163, 230, 53, 0.08); }
            .grid-bg {
                background-image:
                    linear-gradient(rgba(163, 230, 53, 0.07) 1px, transparent 1px),
                    linear-gradient(90deg, rgba(163, 230, 53, 0.07) 1px, transparent 1px);
                background-size: 32px 32px;
            }
        </style>
    </head>
    <body class="min-h-screen bg-zinc-950 font-sans text-zinc-100 antialiased">
        <div class="relative min-h-screen overflow-hidden">
            <div class="pointer-events-none absolute inset-0 grid-bg"></div>
            <div class="pointer-events-none absolute -top-24 left-1/2 h-72 w-[42rem] -translate-x-1/2 rounded-full bg-lime-400/15 blur-3xl"></div>
            <div class="pointer-events-none absolute bottom-0 right-0 h-80 w-80 rounded-full bg-lime-500/10 blur-3xl"></div>

            <header class="relative mx-auto flex w-full max-w-6xl items-center justify-between px-6 py-6">
                <a href="{{ route('home') }}" class="flex items-center gap-3">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-lime-400 text-zinc-950 shadow-lg shadow-lime-500/20">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                            <path d="M12 2a10 10 0 1 0 10 10A10.011 10.011 0 0 0 12 2Zm0 3a2 2 0 1 1-2 2 2 2 0 0 1 2-2Zm-5.66 9.66a2 2 0 1 1 2-2 2 2 0 0 1-2 2Zm9.32 4.68a2 2 0 1 1 2-2 2 2 0 0 1-2 2ZM12 13.5a1.5 1.5 0 1 1 1.5-1.5 1.5 1.5 0 0 1-1.5 1.5Z"/>
                            <path d="M12 7.25A4.75 4.75 0 0 0 7.25 12h1.5A3.25 3.25 0 0 1 12 8.75Zm3.96 1.29-1.06 1.06A3.23 3.23 0 0 1 15.75 12h1.5a4.73 4.73 0 0 0-1.29-3.46ZM7.25 12a4.73 4.73 0 0 0 1.29 3.46l1.06-1.06A3.23 3.23 0 0 1 8.75 12Zm6.21 3.16-1.06 1.06a4.73 4.73 0 0 0 6.06-1.76h-1.72a3.24 3.24 0 0 1-3.28.7Z" opacity=".55"/>
                        </svg>
                    </span>
                    <div class="leading-tight">
                        <p class="text-sm font-semibold tracking-wide text-white">RadSafe Logbook</p>
                        <p class="text-[11px] tracking-[0.2em] text-lime-400/80 uppercase">Radiation Safety</p>
                    </div>
                </a>

                @if (Route::has('login'))
                    <nav class="flex items-center gap-2">
                        @auth
                            <a href="{{ url('/dashboard') }}" class="inline-flex items-center rounded-lg bg-lime-400 px-4 py-2 text-sm font-semibold text-zinc-950 transition hover:bg-lime-300">
                                Buka Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="inline-flex items-center rounded-lg px-4 py-2 text-sm font-medium text-zinc-300 transition hover:text-white">
                                Masuk
                            </a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="inline-flex items-center rounded-lg border border-lime-400/30 bg-lime-400/10 px-4 py-2 text-sm font-semibold text-lime-300 transition hover:bg-lime-400/15 hover:border-lime-400/50">
                                    Daftar
                                </a>
                            @endif
                        @endauth
                    </nav>
                @endif
            </header>

            <main class="relative mx-auto grid w-full max-w-6xl gap-12 px-6 pb-16 pt-8 lg:grid-cols-2 lg:items-center lg:gap-10 lg:pt-14">
                <div>
                    <div class="inline-flex items-center gap-2 rounded-full border border-lime-400/20 bg-lime-400/10 px-3 py-1 text-xs font-medium text-lime-300">
                        <span class="h-1.5 w-1.5 rounded-full bg-lime-400 shadow-[0_0_10px_rgba(163,230,53,0.9)]"></span>
                        Logbook digital untuk proteksi radiasi
                    </div>

                    <h1 class="mt-6 text-4xl font-semibold leading-tight tracking-tight text-white sm:text-5xl">
                        Catat dosis radiasi.
                        <span class="text-lime-400">Pantau batas dengan aman.</span>
                    </h1>

                    <p class="mt-5 max-w-xl text-base leading-relaxed text-zinc-400">
                        RadSafe Logbook membantu <span class="text-zinc-200">Petugas Proteksi Radiasi (PPR)</span> menggantikan pencatatan manual di Excel.
                        Catat dosis, pantau akumulasi tahunan, dan deteksi dini saat dosis staff mendekati batas.
                    </p>

                    <div class="mt-8 flex flex-wrap items-center gap-3">
                        @auth
                            <a href="{{ url('/dashboard') }}" class="inline-flex items-center gap-2 rounded-xl bg-lime-400 px-5 py-3 text-sm font-semibold text-zinc-950 shadow-lg shadow-lime-500/20 transition hover:bg-lime-300">
                                Buka Dashboard
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-4"><path fill-rule="evenodd" d="M3 10a.75.75 0 0 1 .75-.75h10.638L10.23 5.29a.75.75 0 1 1 1.04-1.08l5.5 5.25a.75.75 0 0 1 0 1.08l-5.5 5.25a.75.75 0 1 1-1.04-1.08l4.158-3.96H3.75A.75.75 0 0 1 3 10Z" clip-rule="evenodd"/></svg>
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="inline-flex items-center gap-2 rounded-xl bg-lime-400 px-5 py-3 text-sm font-semibold text-zinc-950 shadow-lg shadow-lime-500/20 transition hover:bg-lime-300">
                                Masuk ke Sistem
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-4"><path fill-rule="evenodd" d="M3 10a.75.75 0 0 1 .75-.75h10.638L10.23 5.29a.75.75 0 1 1 1.04-1.08l5.5 5.25a.75.75 0 0 1 0 1.08l-5.5 5.25a.75.75 0 1 1-1.04-1.08l4.158-3.96H3.75A.75.75 0 0 1 3 10Z" clip-rule="evenodd"/></svg>
                            </a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="inline-flex items-center rounded-xl border border-zinc-700 bg-zinc-900/60 px-5 py-3 text-sm font-medium text-zinc-200 transition hover:border-zinc-600 hover:bg-zinc-800/80">
                                    Buat akun
                                </a>
                            @endif
                        @endauth
                    </div>

                    <div class="mt-10 grid grid-cols-3 gap-4 border-t border-zinc-800/80 pt-6">
                        <div>
                            <p class="text-2xl font-semibold text-lime-400">2</p>
                            <p class="mt-1 text-xs text-zinc-500">Peran: Staff & PPR</p>
                        </div>
                        <div>
                            <p class="text-2xl font-semibold text-lime-400">20 mSv</p>
                            <p class="mt-1 text-xs text-zinc-500">Batas dosis default/tahun</p>
                        </div>
                        <div>
                            <p class="text-2xl font-semibold text-lime-400">Real-time</p>
                            <p class="mt-1 text-xs text-zinc-500">Peringatan batas dosis</p>
                        </div>
                    </div>
                </div>

                <div class="relative">
                    <div class="uranium-glow rounded-2xl border border-zinc-800 bg-zinc-900/70 p-5 backdrop-blur">
                        <div class="flex items-center justify-between border-b border-zinc-800 pb-4">
                            <div>
                                <p class="text-sm font-medium text-white">Status Dosis Staff</p>
                                <p class="text-xs text-zinc-500">Pemantauan tahun {{ now()->year }}</p>
                            </div>
                            <span class="rounded-full bg-lime-400/10 px-2.5 py-1 text-[11px] font-medium text-lime-300 ring-1 ring-lime-400/20">Live Monitor</span>
                        </div>

                        <div class="mt-4 space-y-4">
                            <div class="rounded-xl border border-zinc-800 bg-zinc-950/60 p-4">
                                <div class="flex items-center justify-between gap-4">
                                    <div class="flex items-center gap-3">
                                        <div class="flex h-9 w-9 items-center justify-center rounded-full bg-zinc-800 text-xs font-semibold text-zinc-200">BS</div>
                                        <div>
                                            <p class="text-sm font-medium text-zinc-100">Budi Santoso</p>
                                            <p class="text-xs text-zinc-500">Radiologi</p>
                                        </div>
                                    </div>
                                    <span class="rounded-full bg-emerald-500/10 px-2 py-0.5 text-[11px] font-medium text-emerald-400 ring-1 ring-emerald-500/20">Aman</span>
                                </div>
                                <div class="mt-3">
                                    <div class="mb-1.5 flex items-center justify-between text-[11px]">
                                        <span class="text-zinc-500">6.600 / 20.000 mSv</span>
                                        <span class="text-zinc-400">33%</span>
                                    </div>
                                    <div class="h-1.5 overflow-hidden rounded-full bg-zinc-800">
                                        <div class="h-full w-[33%] rounded-full bg-lime-400"></div>
                                    </div>
                                </div>
                            </div>

                            <div class="rounded-xl border border-amber-500/20 bg-zinc-950/60 p-4">
                                <div class="flex items-center justify-between gap-4">
                                    <div class="flex items-center gap-3">
                                        <div class="flex h-9 w-9 items-center justify-center rounded-full bg-zinc-800 text-xs font-semibold text-zinc-200">SR</div>
                                        <div>
                                            <p class="text-sm font-medium text-zinc-100">Siti Rahayu</p>
                                            <p class="text-xs text-zinc-500">Radioterapi</p>
                                        </div>
                                    </div>
                                    <span class="rounded-full bg-amber-500/10 px-2 py-0.5 text-[11px] font-medium text-amber-400 ring-1 ring-amber-500/20">Mendekati Batas</span>
                                </div>
                                <div class="mt-3">
                                    <div class="mb-1.5 flex items-center justify-between text-[11px]">
                                        <span class="text-zinc-500">17.000 / 20.000 mSv</span>
                                        <span class="text-amber-400">85%</span>
                                    </div>
                                    <div class="h-1.5 overflow-hidden rounded-full bg-zinc-800">
                                        <div class="h-full w-[85%] rounded-full bg-amber-400"></div>
                                    </div>
                                </div>
                            </div>

                            <div class="rounded-xl border border-red-500/20 bg-zinc-950/60 p-4">
                                <div class="flex items-center justify-between gap-4">
                                    <div class="flex items-center gap-3">
                                        <div class="flex h-9 w-9 items-center justify-center rounded-full bg-zinc-800 text-xs font-semibold text-zinc-200">AP</div>
                                        <div>
                                            <p class="text-sm font-medium text-zinc-100">Andi Pratama</p>
                                            <p class="text-xs text-zinc-500">Nuklir Medik</p>
                                        </div>
                                    </div>
                                    <span class="rounded-full bg-red-500/10 px-2 py-0.5 text-[11px] font-medium text-red-400 ring-1 ring-red-500/20">Melebihi Batas</span>
                                </div>
                                <div class="mt-3">
                                    <div class="mb-1.5 flex items-center justify-between text-[11px]">
                                        <span class="text-zinc-500">21.200 / 20.000 mSv</span>
                                        <span class="text-red-400">106%</span>
                                    </div>
                                    <div class="h-1.5 overflow-hidden rounded-full bg-zinc-800">
                                        <div class="h-full w-full rounded-full bg-red-500"></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-4 flex items-start gap-3 rounded-xl border border-lime-400/15 bg-lime-400/5 p-3">
                            <div class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-lime-400/15 text-lime-400">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-4"><path fill-rule="evenodd" d="M18 10a8 8 0 1 1-16 0 8 8 0 0 1 16 0Zm-8-5a.75.75 0 0 1 .75.75v4.5a.75.75 0 0 1-1.5 0v-4.5A.75.75 0 0 1 10 5Zm0 10a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z" clip-rule="evenodd"/></svg>
                            </div>
                            <p class="text-xs leading-relaxed text-zinc-400"><span class="font-medium text-lime-300">Peringatan otomatis</span> membantu PPR mengambil tindakan sebelum dosis melampaui batas tahunan.</p>
                        </div>
                    </div>
                </div>
            </main>

            <footer class="relative mx-auto w-full max-w-6xl px-6 pb-8">
                <div class="flex flex-col items-center justify-between gap-3 border-t border-zinc-800/80 pt-6 text-xs text-zinc-500 sm:flex-row">
                    <p>© {{ now()->year }} RadSafe Logbook. Sistem pencatatan dosis radiasi.</p>
                    <p class="text-zinc-600">Dibuat untuk mendukung keselamatan kerja radiasi.</p>
                </div>
            </footer>
        </div>
    </body>
</html>
