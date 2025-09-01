<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * App\Models\Staff
 *
 * @property int $id
 * @property int $user_id
 * @property int $business_id
 * @property string|null $position
 * @property string|null $bio
 * @property array|null $working_hours
 * @property array|null $availability_settings
 * @property float|null $hourly_rate
 * @property float|null $commission_rate
 * @property bool $can_book_for_others
 * @property bool $is_active
 * @property string|null $profile_image_path
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * 
 * @property-read \App\Models\User $user
 * @property-read \App\Models\Business $business
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Service> $services
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Appointment> $appointments
 * 
 * @method static \Illuminate\Database\Eloquent\Builder|Staff newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Staff newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Staff query()
 * @method static \Illuminate\Database\Eloquent\Builder|Staff whereAvailabilitySettings($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Staff whereBio($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Staff whereBusinessId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Staff whereCanBookForOthers($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Staff whereCommissionRate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Staff whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Staff whereHourlyRate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Staff whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Staff whereIsActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Staff wherePosition($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Staff whereProfileImagePath($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Staff whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Staff whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Staff whereWorkingHours($value)
 * @method static \Database\Factories\StaffFactory factory($count = null, $state = [])
 * 
 * @mixin \Eloquent
 */
class Staff extends Model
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
        'position',
        'bio',
        'working_hours',
        'availability_settings',
        'hourly_rate',
        'commission_rate',
        'can_book_for_others',
        'is_active',
        'profile_image_path',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'working_hours' => 'array',
        'availability_settings' => 'array',
        'hourly_rate' => 'decimal:2',
        'commission_rate' => 'decimal:2',
        'can_book_for_others' => 'boolean',
        'is_active' => 'boolean',
    ];

    /**
     * Get the user associated with this staff member.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the business this staff member works for.
     */
    public function business(): BelongsTo
    {
        return $this->belongsTo(Business::class);
    }

    /**
     * Get the services this staff member can provide.
     */
    public function services(): BelongsToMany
    {
        return $this->belongsToMany(Service::class, 'staff_services')
            ->withPivot('custom_price', 'custom_duration')
            ->withTimestamps();
    }

    /**
     * Get all appointments for this staff member.
     */
    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }
}