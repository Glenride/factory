<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Cashier\Billable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use Billable, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * Sign-in goes through WorkOS AuthKit only. There is no local password
     * login, so `password` stays nullable and is never set by the kit.
     */
    protected $fillable = [
        'name',
        'email',
        'workos_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'trial_ends_at' => 'datetime',
        ];
    }

    /**
     * The workspaces this founder is triaging.
     */
    public function workspaces(): HasMany
    {
        return $this->hasMany(Workspace::class, 'user_id');
    }

    /**
     * Day-2 Ops plan: the highest active paid entitlement, otherwise free.
     * Plan limits are enforced in the controllers from config('day2.plans').
     */
    public function plan(): string
    {
        return Entitlement::planFor($this);
    }

    public function limits(): array
    {
        return config('day2.plans')[$this->plan()]['limits'];
    }
}
