<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Cashier\Billable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use Billable, HasFactory, Notifiable;

    /**
     * Stake Ledger's identity table, namespaced inside the shared database.
     */
    protected $table = 'skin_users';

    /**
     * Sign-in goes through WorkOS AuthKit only, so `password` is never set
     * by the app. `role` is the app role from the PRD: 'free' until a Stripe
     * subscription is active, then 'paid'.
     */
    protected $fillable = [
        'workos_id',
        'email',
        'display_name',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'trial_ends_at' => 'datetime',
        ];
    }

    /**
     * Leagues this user owns.
     */
    public function ownedLeagues()
    {
        return $this->hasMany(League::class, 'owner_workos_id', 'workos_id');
    }

    /**
     * Leagues this user is a member of.
     */
    public function memberships()
    {
        return $this->hasMany(Member::class, 'workos_id', 'workos_id');
    }

    /**
     * The league the signed-in user writes claims to: their own paid league if
     * they have one, otherwise the public sample league.
     */
    public function activeLeague(): ?League
    {
        $owned = $this->ownedLeagues()->where('status', '!=', 'public')->first();

        return $owned ?? League::where('status', 'public')->first();
    }
}
