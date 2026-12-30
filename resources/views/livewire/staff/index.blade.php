<?php

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('components.layouts.app')] class extends Component {
    public ?int $editingId = null;
    public string $name = '';
    public string $email = '';
    public string $nip = '';
    public string $department = '';
    public string $role = 'staff';
    public string $dose_limit_msv = '20.000';

    /**
     * @return array<string, mixed>
     */
    public function with(): array
    {
        $year = now()->year;

        $staff = User::query()
            ->orderByRaw("CASE WHEN role = 'ppr' THEN 0 ELSE 1 END")
            ->orderBy('name')
            ->get()
            ->map(function (User $user) use ($year) {
                $yearly = $user->yearlyDose($year);
                $limit = (float) $user->dose_limit_msv;
                $percent = $limit > 0 ? ($yearly / $limit) * 100 : 0;

                return [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'nip' => $user->nip,
                    'department' => $user->department,
                    'role' => $user->role,
                    'yearly' => $yearly,
                    'limit' => $limit,
                    'percent' => $percent,
                    'status' => match (true) {
                        $percent >= 100 => 'danger',
                        $percent >= 80 => 'warning',
                        default => 'safe',
                    },
                ];
            });

        return [
            'users' => $staff,
            'year' => $year,
        ];
    }

    public function edit(int $userId): void
    {
        $user = User::query()->findOrFail($userId);

        $this->editingId = $user->id;
        $this->name = $user->name;
        $this->email = $user->email;
        $this->nip = (string) ($user->nip ?? '');
        $this->department = (string) ($user->department ?? '');
        $this->role = $user->role;
        $this->dose_limit_msv = (string) $user->dose_limit_msv;

        $this->modal('edit-user')->show();
    }

    public function update(): void
    {
        $authUser = Auth::user();
        abort_unless($authUser->isPpr(), 403);

        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique(User::class, 'email')->ignore($this->editingId)],
            'nip' => ['nullable', 'string', 'max:100'],
            'department' => ['nullable', 'string', 'max:255'],
            'role' => ['required', 'string', Rule::in(['staff', 'ppr'])],
            'dose_limit_msv' => ['required', 'numeric', 'min:0', 'max:9999.999'],
        ]);

        $user = User::query()->findOrFail($this->editingId);
        $user->update($validated);

        $this->modal('edit-user')->close();
        $this->reset(['editingId', 'name', 'email', 'nip', 'department', 'role', 'dose_limit_msv']);
    }
}; ?>

<div class="flex h-full w-full flex-1 flex-col gap-6">
    <div class="flex flex-col gap-2">
        <flux:heading size="xl">Manajemen Pengguna</flux:heading>
        <flux:text>Kelola data staff/petugas, peran, dan batas dosis tahunan.</flux:text>
    </div>

    <flux:callout icon="information-circle" color="sky">
        <flux:callout.heading>Peran</flux:callout.heading>
        <flux:callout.text>
            <strong>PPR</strong> (Petugas Proteksi Radiasi) bertindak sebagai admin yang dapat mencatat dosis dan mengelola data staff.
            <strong>Staff</strong> dapat melihat logbook dan status dosis miliknya sendiri.
        </flux:callout.text>
    </flux:callout>

    <flux:card class="space-y-4">
        <div class="overflow-x-auto">
            <flux:table>
                <flux:table.columns>
                    <flux:table.column>Nama</flux:table.column>
                    <flux:table.column>NIP</flux:table.column>
                    <flux:table.column>Departemen</flux:table.column>
                    <flux:table.column>Peran</flux:table.column>
                    <flux:table.column>Dosis {{ $year }}</flux:table.column>
                    <flux:table.column>Status</flux:table.column>
                    <flux:table.column></flux:table.column>
                </flux:table.columns>
                <flux:table.rows>
                    @foreach ($users as $user)
                        <flux:table.row :key="$user['id']">
                            <flux:table.cell class="font-medium">
                                <div>{{ $user['name'] }}</div>
                                <div class="text-xs text-zinc-500">{{ $user['email'] }}</div>
                            </flux:table.cell>
                            <flux:table.cell>{{ $user['nip'] ?: '-' }}</flux:table.cell>
                            <flux:table.cell>{{ $user['department'] ?: '-' }}</flux:table.cell>
                            <flux:table.cell>
                                @if ($user['role'] === 'ppr')
                                    <flux:badge color="sky">PPR</flux:badge>
                                @else
                                    <flux:badge color="zinc">Staff</flux:badge>
                                @endif
                            </flux:table.cell>
                            <flux:table.cell>
                                <div>{{ number_format($user['yearly'], 3) }} / {{ number_format($user['limit'], 3) }} mSv</div>
                                <div class="mt-1 h-1.5 w-28 overflow-hidden rounded-full bg-zinc-200 dark:bg-zinc-700">
                                    <div
                                        class="h-full rounded-full {{ $user['status'] === 'danger' ? 'bg-red-500' : ($user['status'] === 'warning' ? 'bg-amber-500' : 'bg-emerald-500') }}"
                                        style="width: {{ min($user['percent'], 100) }}%"
                                    ></div>
                                </div>
                            </flux:table.cell>
                            <flux:table.cell>
                                @if ($user['status'] === 'danger')
                                    <flux:badge color="red">Melebihi Batas</flux:badge>
                                @elseif ($user['status'] === 'warning')
                                    <flux:badge color="amber">Mendekati Batas</flux:badge>
                                @else
                                    <flux:badge color="green">Aman</flux:badge>
                                @endif
                            </flux:table.cell>
                            <flux:table.cell>
                                <flux:button size="sm" variant="ghost" icon="pencil-square" wire:click="edit({{ $user['id'] }})">
                                    Edit
                                </flux:button>
                            </flux:table.cell>
                        </flux:table.row>
                    @endforeach
                </flux:table.rows>
            </flux:table>
        </div>
    </flux:card>

    <flux:modal name="edit-user" class="w-full max-w-lg">
        <div class="space-y-6">
            <div>
                <flux:heading size="lg">Edit Pengguna</flux:heading>
                <flux:text>Perbarui data pengguna, peran, dan batas dosis.</flux:text>
            </div>

            <form wire:submit="update" class="space-y-4">
                <flux:input wire:model="name" label="Nama" required />
                <flux:input wire:model="email" type="email" label="Email" required />

                <div class="grid gap-4 sm:grid-cols-2">
                    <flux:input wire:model="nip" label="NIP" placeholder="NIP-..." />
                    <flux:input wire:model="department" label="Departemen" placeholder="Contoh: Radiologi" />
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <flux:select wire:model="role" label="Peran" required>
                        <flux:select.option value="staff">Staff</flux:select.option>
                        <flux:select.option value="ppr">PPR (Admin)</flux:select.option>
                    </flux:select>
                    <flux:input wire:model="dose_limit_msv" type="number" step="0.001" min="0" label="Batas Dosis (mSv/tahun)" required />
                </div>

                <div class="flex justify-end gap-2 pt-2">
                    <flux:modal.close>
                        <flux:button variant="ghost">Batal</flux:button>
                    </flux:modal.close>
                    <flux:button type="submit" variant="primary">Simpan</flux:button>
                </div>
            </form>
        </div>
    </flux:modal>
</div>
