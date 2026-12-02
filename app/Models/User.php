<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'employee_id',
        'name',
        'password',
        'role',
        'is_active',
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
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function placements(): HasMany
    {
        return $this->hasMany(Placement::class);
    }

    // Penempatan yang berlaku hari ini (kalau ada)
    public function activePlacement(): HasOne
    {
        return $this->hasOne(Placement::class)->active()->latest('start_date');
    }

    public function isReceiving(): bool
    {
        if ($this->role === 'admin') {
            return false;
        }

        $placement = $this->relationLoaded('activePlacement')
            ? $this->activePlacement
            : $this->activePlacement()->with('division')->first();

        return (bool) $placement?->division?->isReceiving();
    }

    public function isKapok(): bool
    {
        if ($this->role === 'admin') {
            return false;
        }

        $placement = $this->relationLoaded('activePlacement')
            ? $this->activePlacement
            : $this->activePlacement()->first();

        return $placement?->position === 'kapok';
    }

    public function hasDashboard(): bool
    {
        return $this->role === 'admin' || $this->isKapok();
    }

    public function homeRouteName(): string
    {
        if ($this->hasDashboard()) {
            return 'dashboard';
        }

        return $this->isReceiving() ? 'error-reports.index' : 'work-logs.index';
    }
}
