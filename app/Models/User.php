<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

#[Fillable([
    'name', 'email', 'password', 'role', 'phone', 'gender', 'date_of_birth',
    'weight_kg', 'height_cm', 'activity_level', 'goal', 'health_notes', 'address',
    'location_id', 'referral_code', 'referred_by', 'partner_type', 'partner_status',
    'bank_name', 'bank_account', 'onboarded_at', 'allergens_prompted_at',
])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'date_of_birth' => 'date',
            'weight_kg' => 'decimal:2',
            'onboarded_at' => 'datetime',
            'allergens_prompted_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (User $user) {
            if (! $user->referral_code) {
                $user->referral_code = strtoupper(Str::random(8));
            }
            if (! $user->role) {
                $user->role = 'customer';
            }
        });
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isApprovedPartner(): bool
    {
        return $this->role === 'partner' && $this->partner_status === 'approved';
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }

    public function allergies(): BelongsToMany
    {
        return $this->belongsToMany(Allergen::class, 'allergen_user');
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class);
    }

    public function activeSubscription(): ?Subscription
    {
        return $this->subscriptions()->where('status', 'active')->latest('starts_on')->first()
            ?? $this->subscriptions()->where('status', 'paused')->latest('starts_on')->first();
    }

    public function blacklistedMeals(): BelongsToMany
    {
        return $this->belongsToMany(Meal::class, 'meal_blacklists')->withTimestamps();
    }

    public function earnings(): HasMany
    {
        return $this->hasMany(PartnerEarning::class, 'partner_id');
    }
}
