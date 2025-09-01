<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * App\Models\Appointment
 *
 * @property int $id
 * @property int $business_id
 * @property int $customer_id
 * @property int $staff_id
 * @property int $service_id
 * @property \Illuminate\Support\Carbon $start_time
 * @property \Illuminate\Support\Carbon $end_time
 * @property string $status
 * @property float $price
 * @property float $deposit_paid
 * @property float $total_paid
 * @property string $payment_status
 * @property string|null $notes
 * @property string|null $cancellation_reason
 * @property \Illuminate\Support\Carbon|null $cancelled_at
 * @property int|null $cancelled_by
 * @property array|null $reminder_settings
 * @property bool $is_virtual
 * @property string|null $virtual_meeting_link
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * 
 * @property-read \App\Models\Business $business
 * @property-read \App\Models\User $customer
 * @property-read \App\Models\Staff $staff
 * @property-read \App\Models\Service $service
 * @property-read \App\Models\User|null $cancelledBy
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Payment> $payments
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Notification> $notifications
 * 
 * @method static \Illuminate\Database\Eloquent\Builder|Appointment newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Appointment newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Appointment query()
 * @method static \Illuminate\Database\Eloquent\Builder|Appointment whereBusinessId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Appointment whereCancellationReason($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Appointment whereCancelledAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Appointment whereCancelledBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Appointment whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Appointment whereCustomerId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Appointment whereDepositPaid($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Appointment whereEndTime($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Appointment whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Appointment whereIsVirtual($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Appointment whereNotes($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Appointment wherePaymentStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Appointment wherePrice($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Appointment whereReminderSettings($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Appointment whereServiceId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Appointment whereStaffId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Appointment whereStartTime($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Appointment whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Appointment whereTotalPaid($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Appointment whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Appointment whereVirtualMeetingLink($value)
 * @method static \Database\Factories\AppointmentFactory factory($count = null, $state = [])
 * 
 * @mixin \Eloquent
 */
class Appointment extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'business_id',
        'customer_id',
        'staff_id',
        'service_id',
        'start_time',
        'end_time',
        'status',
        'price',
        'deposit_paid',
        'total_paid',
        'payment_status',
        'notes',
        'cancellation_reason',
        'cancelled_at',
        'cancelled_by',
        'reminder_settings',
        'is_virtual',
        'virtual_meeting_link',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime',
        'price' => 'decimal:2',
        'deposit_paid' => 'decimal:2',
        'total_paid' => 'decimal:2',
        'cancelled_at' => 'datetime',
        'reminder_settings' => 'array',
        'is_virtual' => 'boolean',
    ];

    /**
     * Get the business this appointment belongs to.
     */
    public function business(): BelongsTo
    {
        return $this->belongsTo(Business::class);
    }

    /**
     * Get the customer for this appointment.
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    /**
     * Get the staff member for this appointment.
     */
    public function staff(): BelongsTo
    {
        return $this->belongsTo(Staff::class);
    }

    /**
     * Get the service for this appointment.
     */
    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    /**
     * Get the user who cancelled this appointment.
     */
    public function cancelledBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cancelled_by');
    }

    /**
     * Get all payments for this appointment.
     */
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    /**
     * Get all notifications for this appointment.
     */
    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class);
    }
}