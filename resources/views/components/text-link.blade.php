<a
    {{ $attributes->merge(['class' => 'text-sm text-lime-400/90 underline decoration-lime-400/30 underline-offset-4 transition-colors duration-200 hover:text-lime-300 hover:decoration-lime-400/70']) }}
    wire:navigate
>
    {{ $slot }}
</a>
