<?php

use App\Models\DoseLog;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;
use Livewire\WithPagination;

new #[Layout('components.layouts.app')] class extends Component {
    use WithPagination;

    public string $filterUser = '';
    public string $filterYear = '';

    public string $user_id = '';
    public string $log_date = '';
    public string $dose_msv = '';
    public string $activity = '';
    public string $location = '';
    public string $notes = '';

    public function mount(): void
    {
        $this->filterYear = (string) now()->year;
        $this->log_date = now()->toDateString();
    }

    /**
     * @return array<string, mixed>
     */
    public function with(): array
    {
        $authUser = Auth::user();

        $query = DoseLog::query()
            ->with(['user', 'recorder'])
            ->when(! $authUser->isPpr(), fn ($q) => $q->where('user_id', $authUser->id))
            ->when($authUser->isPpr() && $this->filterUser !== '', fn ($q) => $q->where('user_id', $this->filterUser))
            ->when($this->filterYear !== '', fn ($q) => $q->whereYear('log_date', $this->filterYear))
            ->latest('log_date')
            ->latest('id');

        $staffOptions = $authUser->isPpr()
            ? User::query()->where('role', 'staff')->orderBy('name')->get()
            : collect();

        $years = DoseLog::query()
            ->when(! $authUser->isPpr(), fn ($q) => $q->where('user_id', $authUser->id))
            ->selectRaw('YEAR(log_date) as year')
            ->distinct()
            ->orderByDesc('year')
            ->pluck('year')
            ->map(fn ($y) => (string) $y)
            ->values();

        if (! $years->contains((string) now()->year)) {
            $years->prepend((string) now()->year);
        }

        return [
            'logs' => $query->paginate(15),
            'staffOptions' => $staffOptions,
            'years' => $years,
            'isPpr' => $authUser->isPpr(),
        ];
    }

    public function save(): void
    {
        $authUser = Auth::user();
        abort_unless($authUser->isPpr(), 403);

        $validated = $this->validate([
            'user_id' => ['required', 'integer', Rule::exists('users', 'id')->where('role', 'staff')],
            'log_date' => ['required', 'date'],
            'dose_msv' => ['required', 'numeric', 'min:0', 'max:9999.999'],
            'activity' => ['required', 'string', 'max:255'],
            'location' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        DoseLog::query()->create([
            ...$validated,
            'recorded_by' => $authUser->id,
        ]);

        $this->reset(['user_id', 'dose_msv', 'activity', 'location', 'notes']);
        $this->log_date = now()->toDateString();
        $this->resetPage();

        $this->modal('create-dose-log')->close();
        $this->dispatch('dose-log-saved');
    }

    public function updatedFilterUser(): void
    {
        $this->resetPage();
    }

    public function updatedFilterYear(): void
    {
        $this->resetPage();
    }
}; ?>

<div class="flex h-full w-full flex-1 flex-col gap-6">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
        <div>
            <flux:heading size="xl">Logbook Dosis Radiasi</flux:heading>
            <flux:text>Catatan pengukuran dosis radiasi untuk pemantauan keselamatan.</flux:text>
        </div>

        @if ($isPpr)
            <flux:modal.trigger name="create-dose-log">
                <flux:button variant="primary" icon="plus">Catat Dosis</flux:button>
            </flux:modal.trigger>
        @endif
    </div>

    <flux:card class="space-y-4">
        <div class="grid gap-4 md:grid-cols-3">
            @if ($isPpr)
                <flux:select wire:model.live="filterUser" label="Filter Staff" placeholder="Semua staff">
                    <flux:select.option value="">Semua staff</flux:select.option>
                    @foreach ($staffOptions as $staff)
                        <flux:select.option value="{{ $staff->id }}">{{ $staff->name }}</flux:select.option>
                    @endforeach
                </flux:select>
            @endif

            <flux:select wire:model.live="filterYear" label="Tahun">
                @foreach ($years as $year)
                    <flux:select.option value="{{ $year }}">{{ $year }}</flux:select.option>
                @endforeach
            </flux:select>
        </div>
    </flux:card>

    <flux:card class="space-y-4">
        <div class="overflow-x-auto">
            <flux:table>
                <flux:table.columns>
                    <flux:table.column>Tanggal</flux:table.column>
                    @if ($isPpr)
                        <flux:table.column>Staff</flux:table.column>
                    @endif
                    <flux:table.column>Aktivitas</flux:table.column>
                    <flux:table.column>Lokasi</flux:table.column>
                    <flux:table.column>Dosis (mSv)</flux:table.column>
                    <flux:table.column>Dicatat Oleh</flux:table.column>
                    <flux:table.column>Catatan</flux:table.column>
                </flux:table.columns>
                <flux:table.rows>
                    @forelse ($logs as $log)
                        <flux:table.row :key="$log->id">
                            <flux:table.cell class="whitespace-nowrap">{{ $log->log_date->format('d M Y') }}</flux:table.cell>
                            @if ($isPpr)
                                <flux:table.cell class="font-medium">
                                    <div>{{ $log->user->name }}</div>
                                    <div class="text-xs text-zinc-500">{{ $log->user->nip ?: '-' }}</div>
                                </flux:table.cell>
                            @endif
                            <flux:table.cell>{{ $log->activity }}</flux:table.cell>
                            <flux:table.cell>{{ $log->location ?: '-' }}</flux:table.cell>
                            <flux:table.cell>
                                <flux:badge color="zinc">{{ number_format((float) $log->dose_msv, 3) }}</flux:badge>
                            </flux:table.cell>
                            <flux:table.cell>{{ $log->recorder->name }}</flux:table.cell>
                            <flux:table.cell class="max-w-xs truncate">{{ $log->notes ?: '-' }}</flux:table.cell>
                        </flux:table.row>
                    @empty
                        <flux:table.row>
                            <flux:table.cell colspan="{{ $isPpr ? 7 : 6 }}" class="py-8 text-center text-zinc-500">
                                Belum ada catatan dosis untuk filter ini.
                            </flux:table.cell>
                        </flux:table.row>
                    @endforelse
                </flux:table.rows>
            </flux:table>
        </div>

        <div>
            {{ $logs->links() }}
        </div>
    </flux:card>

    @if ($isPpr)
        <flux:modal name="create-dose-log" class="w-full max-w-lg">
            <div class="space-y-6">
                <div>
                    <flux:heading size="lg">Catat Dosis Radiasi</flux:heading>
                    <flux:text>Tambahkan catatan dosis untuk staff.</flux:text>
                </div>

                <form wire:submit="save" class="space-y-4">
                    <flux:select wire:model="user_id" label="Staff" placeholder="Pilih staff" required>
                        @foreach ($staffOptions as $staff)
                            <flux:select.option value="{{ $staff->id }}">
                                {{ $staff->name }} {{ $staff->nip ? '(' . $staff->nip . ')' : '' }}
                            </flux:select.option>
                        @endforeach
                    </flux:select>
                    @error('user_id') <flux:text class="text-sm !text-red-600">{{ $message }}</flux:text> @enderror

                    <div class="grid gap-4 sm:grid-cols-2">
                        <flux:input wire:model="log_date" type="date" label="Tanggal" required />
                        <flux:input wire:model="dose_msv" type="number" step="0.001" min="0" label="Dosis (mSv)" placeholder="0.000" required />
                    </div>

                    <flux:input wire:model="activity" label="Aktivitas / Pekerjaan" placeholder="Contoh: Pemeriksaan rutin radiografi" required />
                    <flux:input wire:model="location" label="Lokasi (opsional)" placeholder="Contoh: Ruang Radiologi" />
                    <flux:textarea wire:model="notes" label="Catatan (opsional)" rows="3" placeholder="Catatan tambahan..." />

                    <div class="flex justify-end gap-2 pt-2">
                        <flux:modal.close>
                            <flux:button variant="ghost">Batal</flux:button>
                        </flux:modal.close>
                        <flux:button type="submit" variant="primary">Simpan</flux:button>
                    </div>
                </form>
            </div>
        </flux:modal>
    @endif
</div>
