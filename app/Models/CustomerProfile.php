<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * App\Models\CustomerProfile
 *
 * @property int $id
 * @property int $user_id
 * @property int $business_id
 * @property int $loyalty_points
 * @property int $total_appointments
 * @property float $total_spent
 * @property \Illuminate\Support\Carbon|null $first_visit
 * @property \Illuminate\Support\Carbon|null $last_visit
 * @property array|null $preferences
 * @property string|null $notes
 * @property bool $is_vip
 * @property string|null $referral_code
 * @property int|null $referred_by
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * 
 * @property-read \App\Models\User $user
 * @property-read \App\Models\Business $business
 * @property-read \App\Models\User|null $referrer
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\LoyaltyTransaction> $loyaltyTransactions
 * 
 * @method static \Illuminate\Database\Eloquent\Builder|CustomerProfile newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|CustomerProfile newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|CustomerProfile query()
 * @method static \Illuminate\Database\Eloquent\Builder|CustomerProfile whereBusinessId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CustomerProfile whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CustomerProfile whereFirstVisit($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CustomerProfile whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CustomerProfile whereIsVip($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CustomerProfile whereLastVisit($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CustomerProfile whereLoyaltyPoints($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CustomerProfile whereNotes($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CustomerProfile wherePreferences($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CustomerProfile whereReferralCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CustomerProfile whereReferredBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CustomerProfile whereTotalAppointments($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CustomerProfile whereTotalSpent($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CustomerProfile whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CustomerProfile whereUserId($value)
 * @method static \Database\Factories\CustomerProfileFactory factory($count = null, $state = [])
 * 
 * @mixin \Eloquent
 */
class CustomerProfile extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'business_id',
        'loyalty_points',
        'total_appointments',
        'total_spent',
        'first_visit',
        'last_visit',
        'preferences',
        'notes',
        'is_vip',
        'referral_code',
        'referred_by',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'total_spent' => 'decimal:2',
        'first_visit' => 'datetime',
        'last_visit' => 'datetime',
        'preferences' => 'array',
        'is_vip' => 'boolean',
    ];

    /**
     * Get the user this profile belongs to.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the business this profile belongs to.
     */
    public function business(): BelongsTo
    {
        return $this->belongsTo(Business::class);
    }

    /**
     * Get the user who referred this customer.
     */
    public function referrer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'referred_by');
    }

    /**
     * Get all loyalty transactions for this customer profile.
     */
    public function loyaltyTransactions(): HasMany
    {
        return $this->hasMany(LoyaltyTransaction::class);
    }
}