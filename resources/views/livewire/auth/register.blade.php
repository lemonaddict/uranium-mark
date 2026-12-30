<?php

use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('components.layouts.auth')] class extends Component {
    public string $name = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';

    /**
     * Handle an incoming registration request.
     */
    public function register(): void
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'string', 'confirmed', Rules\Password::defaults()],
        ]);

        $validated['password'] = Hash::make($validated['password']);
        $validated['role'] = 'staff';

        event(new Registered(($user = User::create($validated))));

        Auth::login($user);

        $this->redirect(route('dashboard', absolute: false), navigate: true);
    }
}; ?>

<div class="flex flex-col gap-6">
    <x-auth-header title="Buat akun baru" description="Daftarkan akun untuk mengakses RadSafe Logbook" />

    <!-- Session Status -->
    <x-auth-session-status class="text-center" :status="session('status')" />

    <form wire:submit="register" class="flex flex-col gap-5">
        <flux:input
            wire:model="name"
            id="name"
            label="Nama lengkap"
            type="text"
            name="name"
            required
            autofocus
            autocomplete="name"
            placeholder="Nama lengkap"
        />

        <flux:input
            wire:model="email"
            id="email"
            label="Email"
            type="email"
            name="email"
            required
            autocomplete="email"
            placeholder="nama@contoh.com"
        />

        <flux:input
            wire:model="password"
            id="password"
            label="Kata sandi"
            type="password"
            name="password"
            required
            autocomplete="new-password"
            placeholder="Buat kata sandi"
            viewable
        />

        <flux:input
            wire:model="password_confirmation"
            id="password_confirmation"
            label="Konfirmasi kata sandi"
            type="password"
            name="password_confirmation"
            required
            autocomplete="new-password"
            placeholder="Ulangi kata sandi"
            viewable
        />

        <flux:button type="submit" variant="primary" class="w-full !bg-lime-400 !text-zinc-950 hover:!bg-lime-300 !border-lime-400">
            Buat akun
        </flux:button>
    </form>

    <div class="space-x-1 text-center text-sm text-zinc-400">
        <span>Sudah punya akun?</span>
        <x-text-link href="{{ route('login') }}">Masuk</x-text-link>
    </div>
</div>
