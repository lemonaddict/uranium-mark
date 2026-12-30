@props([
    'title',
    'description',
])

<div class="flex w-full flex-col gap-2 text-center">
    <h1 class="text-2xl font-semibold tracking-tight text-white">{{ $title }}</h1>
    <p class="text-center text-sm text-zinc-400">{{ $description }}</p>
</div>
