<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

class User extends Authenticatable // implements MustVerifyEmail
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'nip',
        'department',
        'dose_limit_msv',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'dose_limit_msv' => 'decimal:3',
        ];
    }

    /**
     * Get the user's initials.
     */
    public function initials(): string
    {
        return Str::of($this->name)
            ->explode(' ')
            ->take(2)
            ->map(fn (string $name) => Str::of($name)->substr(0, 1))
            ->implode('');
    }

    public function isPpr(): bool
    {
        return $this->role === 'ppr';
    }

    public function isStaff(): bool
    {
        return $this->role === 'staff';
    }

    /**
     * @return HasMany<DoseLog, $this>
     */
    public function doseLogs(): HasMany
    {
        return $this->hasMany(DoseLog::class);
    }

    /**
     * @return HasMany<DoseLog, $this>
     */
    public function recordedDoseLogs(): HasMany
    {
        return $this->hasMany(DoseLog::class, 'recorded_by');
    }

    public function yearlyDose(float|int|null $year = null): float
    {
        $year = $year ?? now()->year;

        return (float) $this->doseLogs()
            ->whereYear('log_date', $year)
            ->sum('dose_msv');
    }

    public function doseUsagePercent(?int $year = null): float
    {
        $limit = (float) $this->dose_limit_msv;

        if ($limit <= 0) {
            return 0.0;
        }

        return ($this->yearlyDose($year) / $limit) * 100;
    }

    public function doseStatus(?int $year = null): string
    {
        $percent = $this->doseUsagePercent($year);

        return match (true) {
            $percent >= 100 => 'danger',
            $percent >= 80 => 'warning',
            default => 'safe',
        };
    }
}
