<?php

use App\Models\DoseLog;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('components.layouts.app')] class extends Component {
    /**
     * @return array<string, mixed>
     */
    public function with(): array
    {
        $user = Auth::user();
        $year = now()->year;

        $myYearlyDose = $user->yearlyDose($year);
        $myLimit = (float) $user->dose_limit_msv;
        $myPercent = $myLimit > 0 ? min(($myYearlyDose / $myLimit) * 100, 999) : 0;
        $myStatus = $user->doseStatus($year);

        $recentLogs = DoseLog::query()
            ->with(['user', 'recorder'])
            ->when(! $user->isPpr(), fn ($query) => $query->where('user_id', $user->id))
            ->latest('log_date')
            ->latest('id')
            ->limit(8)
            ->get();

        $staffAlerts = collect();
        $staffCount = 0;
        $totalLogsThisYear = 0;

        if ($user->isPpr()) {
            $staffAlerts = User::query()
                ->where('role', 'staff')
                ->orderBy('name')
                ->get()
                ->map(function (User $staff) use ($year) {
                    $yearly = $staff->yearlyDose($year);
                    $limit = (float) $staff->dose_limit_msv;
                    $percent = $limit > 0 ? ($yearly / $limit) * 100 : 0;

                    return [
                        'id' => $staff->id,
                        'name' => $staff->name,
                        'nip' => $staff->nip,
                        'department' => $staff->department,
                        'yearly' => $yearly,
                        'limit' => $limit,
                        'percent' => $percent,
                        'status' => match (true) {
                            $percent >= 100 => 'danger',
                            $percent >= 80 => 'warning',
                            default => 'safe',
                        },
                    ];
                })
                ->sortByDesc('percent')
                ->values();

            $staffCount = $staffAlerts->count();
            $totalLogsThisYear = DoseLog::query()->whereYear('log_date', $year)->count();
        }

        return [
            'year' => $year,
            'myYearlyDose' => $myYearlyDose,
            'myLimit' => $myLimit,
            'myPercent' => $myPercent,
            'myStatus' => $myStatus,
            'recentLogs' => $recentLogs,
            'staffAlerts' => $staffAlerts,
            'staffCount' => $staffCount,
            'totalLogsThisYear' => $totalLogsThisYear,
        ];
    }
}; ?>

<div class="flex h-full w-full flex-1 flex-col gap-6">
    <div class="flex flex-col gap-2">
        <flux:heading size="xl">Dashboard Keselamatan Radiasi</flux:heading>
        <flux:text>Ringkasan dosis radiasi tahun {{ $year }}.</flux:text>
    </div>

    <div class="grid gap-4 md:grid-cols-3">
        <flux:card class="space-y-3">
            <div class="flex items-center justify-between">
                <flux:text>Dosis Tahun Ini</flux:text>
                @if ($myStatus === 'danger')
                    <flux:badge color="red">Melebihi Batas</flux:badge>
                @elseif ($myStatus === 'warning')
                    <flux:badge color="amber">Mendekati Batas</flux:badge>
                @else
                    <flux:badge color="green">Aman</flux:badge>
                @endif
            </div>
            <div>
                <p class="text-3xl font-semibold text-zinc-900 dark:text-zinc-100">
                    {{ number_format($myYearlyDose, 3) }} <span class="text-base font-normal text-zinc-500">mSv</span>
                </p>
                <flux:text class="mt-1">dari batas {{ number_format($myLimit, 3) }} mSv</flux:text>
            </div>
            <div class="h-2 w-full overflow-hidden rounded-full bg-zinc-200 dark:bg-zinc-700">
                <div
                    class="h-full rounded-full {{ $myStatus === 'danger' ? 'bg-red-500' : ($myStatus === 'warning' ? 'bg-amber-500' : 'bg-emerald-500') }}"
                    style="width: {{ min($myPercent, 100) }}%"
                ></div>
            </div>
            <flux:text class="text-sm">{{ number_format(min($myPercent, 999), 1) }}% dari batas tahunan</flux:text>
        </flux:card>

        <flux:card class="space-y-3">
            <flux:text>Sisa Dosis</flux:text>
            <div>
                <p class="text-3xl font-semibold text-zinc-900 dark:text-zinc-100">
                    {{ number_format(max($myLimit - $myYearlyDose, 0), 3) }} <span class="text-base font-normal text-zinc-500">mSv</span>
                </p>
                <flux:text class="mt-1">tersisa tahun {{ $year }}</flux:text>
            </div>
            <flux:text class="text-sm">Batas dosis tahunan mengikuti pengaturan akun (default 20 mSv/tahun).</flux:text>
        </flux:card>

        <flux:card class="space-y-3">
            <flux:text>{{ auth()->user()->isPpr() ? 'Ringkasan PPR' : 'Info Akun' }}</flux:text>
            @if (auth()->user()->isPpr())
                <div class="space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-zinc-600 dark:text-zinc-300">Jumlah staff</span>
                        <span class="font-semibold text-zinc-900 dark:text-zinc-100">{{ $staffCount }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-zinc-600 dark:text-zinc-300">Log dosis tahun ini</span>
                        <span class="font-semibold text-zinc-900 dark:text-zinc-100">{{ $totalLogsThisYear }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-zinc-600 dark:text-zinc-300">Staff perlu perhatian</span>
                        <span class="font-semibold text-zinc-900 dark:text-zinc-100">{{ $staffAlerts->whereIn('status', ['warning', 'danger'])->count() }}</span>
                    </div>
                </div>
            @else
                <div class="space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-zinc-600 dark:text-zinc-300">NIP</span>
                        <span class="font-medium text-zinc-900 dark:text-zinc-100">{{ auth()->user()->nip ?: '-' }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-zinc-600 dark:text-zinc-300">Departemen</span>
                        <span class="font-medium text-zinc-900 dark:text-zinc-100">{{ auth()->user()->department ?: '-' }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-zinc-600 dark:text-zinc-300">Peran</span>
                        <flux:badge color="zinc">Staff</flux:badge>
                    </div>
                </div>
            @endif
        </flux:card>
    </div>

    @if (auth()->user()->isPpr())
        <flux:card class="space-y-4">
            <div class="flex items-center justify-between gap-4">
                <div>
                    <flux:heading size="lg">Status Dosis Staff</flux:heading>
                    <flux:text>Pantau akumulasi dosis tahunan dan staff yang mendekati/melebihi batas.</flux:text>
                </div>
                <flux:button :href="route('staff.index')" wire:navigate icon="users" variant="primary">
                    Kelola Staff
                </flux:button>
            </div>

            <div class="overflow-x-auto">
                <flux:table>
                    <flux:table.columns>
                        <flux:table.column>Nama</flux:table.column>
                        <flux:table.column>Departemen</flux:table.column>
                        <flux:table.column>Dosis {{ $year }}</flux:table.column>
                        <flux:table.column>Batas</flux:table.column>
                        <flux:table.column>Persentase</flux:table.column>
                        <flux:table.column>Status</flux:table.column>
                    </flux:table.columns>
                    <flux:table.rows>
                        @forelse ($staffAlerts as $staff)
                            <flux:table.row :key="$staff['id']">
                                <flux:table.cell class="font-medium">
                                    <div>{{ $staff['name'] }}</div>
                                    <div class="text-xs text-zinc-500">{{ $staff['nip'] ?: '-' }}</div>
                                </flux:table.cell>
                                <flux:table.cell>{{ $staff['department'] ?: '-' }}</flux:table.cell>
                                <flux:table.cell>{{ number_format($staff['yearly'], 3) }} mSv</flux:table.cell>
                                <flux:table.cell>{{ number_format($staff['limit'], 3) }} mSv</flux:table.cell>
                                <flux:table.cell>{{ number_format(min($staff['percent'], 999), 1) }}%</flux:table.cell>
                                <flux:table.cell>
                                    @if ($staff['status'] === 'danger')
                                        <flux:badge color="red">Melebihi Batas</flux:badge>
                                    @elseif ($staff['status'] === 'warning')
                                        <flux:badge color="amber">Mendekati Batas</flux:badge>
                                    @else
                                        <flux:badge color="green">Aman</flux:badge>
                                    @endif
                                </flux:table.cell>
                            </flux:table.row>
                        @empty
                            <flux:table.row>
                                <flux:table.cell colspan="6" class="py-6 text-center text-zinc-500">
                                    Belum ada data staff.
                                </flux:table.cell>
                            </flux:table.row>
                        @endforelse
                    </flux:table.rows>
                </flux:table>
            </div>
        </flux:card>
    @endif

    <flux:card class="space-y-4">
        <div class="flex items-center justify-between gap-4">
            <div>
                <flux:heading size="lg">{{ auth()->user()->isPpr() ? 'Log Dosis Terbaru' : 'Riwayat Dosis Saya' }}</flux:heading>
                <flux:text>Catatan pengukuran dosis radiasi terbaru.</flux:text>
            </div>
            <flux:button :href="route('dose-logs.index')" wire:navigate icon="clipboard-document-list" variant="ghost">
                Lihat semua
            </flux:button>
        </div>

        <div class="overflow-x-auto">
            <flux:table>
                <flux:table.columns>
                    <flux:table.column>Tanggal</flux:table.column>
                    @if (auth()->user()->isPpr())
                        <flux:table.column>Staff</flux:table.column>
                    @endif
                    <flux:table.column>Aktivitas</flux:table.column>
                    <flux:table.column>Lokasi</flux:table.column>
                    <flux:table.column>Dosis</flux:table.column>
                    <flux:table.column>Dicatat Oleh</flux:table.column>
                </flux:table.columns>
                <flux:table.rows>
                    @forelse ($recentLogs as $log)
                        <flux:table.row :key="$log->id">
                            <flux:table.cell>{{ $log->log_date->format('d M Y') }}</flux:table.cell>
                            @if (auth()->user()->isPpr())
                                <flux:table.cell class="font-medium">{{ $log->user->name }}</flux:table.cell>
                            @endif
                            <flux:table.cell>{{ $log->activity }}</flux:table.cell>
                            <flux:table.cell>{{ $log->location ?: '-' }}</flux:table.cell>
                            <flux:table.cell>
                                <flux:badge color="zinc">{{ number_format((float) $log->dose_msv, 3) }} mSv</flux:badge>
                            </flux:table.cell>
                            <flux:table.cell>{{ $log->recorder->name }}</flux:table.cell>
                        </flux:table.row>
                    @empty
                        <flux:table.row>
                            <flux:table.cell colspan="{{ auth()->user()->isPpr() ? 6 : 5 }}" class="py-6 text-center text-zinc-500">
                                Belum ada catatan dosis.
                            </flux:table.cell>
                        </flux:table.row>
                    @endforelse
                </flux:table.rows>
            </flux:table>
        </div>
    </flux:card>
</div>
