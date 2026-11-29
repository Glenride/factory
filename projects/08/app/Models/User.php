<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Cashier\Billable;

class User extends Authenticatable
{
    use HasFactory, Billable;

    /*
     * Identity lives in this app's own table inside the shared database.
     * Sign-in goes through the shared Albert Pass WorkOS application, so
     * WorkOS users have no local password.
     */
    protected $table = 'app_08_users';

    protected $fillable = [
        'name',
        'email',
        'password',
        'workos_id',
        'stripe_id',
        'plan',
        'stripe_payment_id',
        'stripe_receipt_url',
    ];

    /**
     * Every account starts on the free plan until a Stripe payment lands.
     */
    protected $attributes = ['plan' => 'free'];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'trial_ends_at' => 'datetime',
    ];

    public function bruises(): HasMany
    {
        return $this->hasMany(Bruise::class, 'user_id');
    }

    public function sprints(): HasMany
    {
        return $this->hasMany(Sprint::class, 'user_id');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class, 'user_id');
    }

    /*
     * A paid plan (Sprint or Review) unlocks the worksheet, the PDF export
     * and the review booking flow. A failed or cancelled payment leaves the
     * plan at free, so nothing is unlocked.
     */
    public function hasPaidAccess(): bool
    {
        return in_array($this->plan, ['sprint', 'review'], true);
    }

    public function isSignedInWithWorkOS(): bool
    {
        return $this->workos_id !== null;
    }
}
