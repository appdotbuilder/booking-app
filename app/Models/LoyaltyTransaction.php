<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * App\Models\LoyaltyTransaction
 *
 * @property int $id
 * @property int $customer_profile_id
 * @property int|null $appointment_id
 * @property string $type
 * @property int $points
 * @property string $description
 * @property \Illuminate\Support\Carbon|null $expires_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * 
 * @property-read \App\Models\CustomerProfile $customerProfile
 * @property-read \App\Models\Appointment|null $appointment
 * 
 * @method static \Illuminate\Database\Eloquent\Builder|LoyaltyTransaction newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|LoyaltyTransaction newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|LoyaltyTransaction query()
 * @method static \Illuminate\Database\Eloquent\Builder|LoyaltyTransaction whereAppointmentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|LoyaltyTransaction whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|LoyaltyTransaction whereCustomerProfileId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|LoyaltyTransaction whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|LoyaltyTransaction whereExpiresAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|LoyaltyTransaction whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|LoyaltyTransaction wherePoints($value)
 * @method static \Illuminate\Database\Eloquent\Builder|LoyaltyTransaction whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|LoyaltyTransaction whereUpdatedAt($value)
 * @method static \Database\Factories\LoyaltyTransactionFactory factory($count = null, $state = [])
 * 
 * @mixin \Eloquent
 */
class LoyaltyTransaction extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'customer_profile_id',
        'appointment_id',
        'type',
        'points',
        'description',
        'expires_at',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'expires_at' => 'datetime',
    ];

    /**
     * Get the customer profile this transaction belongs to.
     */
    public function customerProfile(): BelongsTo
    {
        return $this->belongsTo(CustomerProfile::class);
    }

    /**
     * Get the appointment that generated this transaction.
     */
    public function appointment(): BelongsTo
    {
        return $this->belongsTo(Appointment::class);
    }
}