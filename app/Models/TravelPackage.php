<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * App\Models\TravelPackage
 *
 * @property int $id
 * @property string $name
 * @property string $description
 * @property string $destination
 * @property int $duration_days
 * @property float $price
 * @property int $max_capacity
 * @property int $available_spots
 * @property \Illuminate\Support\Carbon $start_date
 * @property \Illuminate\Support\Carbon $end_date
 * @property array|null $inclusions
 * @property array|null $exclusions
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\Booking[] $bookings
 * @property-read int|null $bookings_count
 * 
 * @method static \Illuminate\Database\Eloquent\Builder|TravelPackage newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|TravelPackage newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|TravelPackage query()
 * @method static \Illuminate\Database\Eloquent\Builder|TravelPackage whereAvailableSpots($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TravelPackage whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TravelPackage whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TravelPackage whereDestination($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TravelPackage whereDurationDays($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TravelPackage whereEndDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TravelPackage whereExclusions($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TravelPackage whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TravelPackage whereInclusions($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TravelPackage whereMaxCapacity($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TravelPackage whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TravelPackage wherePrice($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TravelPackage whereStartDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TravelPackage whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TravelPackage whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TravelPackage active()
 * @method static \Database\Factories\TravelPackageFactory factory($count = null, $state = [])
 * 
 * @mixin \Eloquent
 */
class TravelPackage extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'description',
        'destination',
        'duration_days',
        'price',
        'max_capacity',
        'available_spots',
        'start_date',
        'end_date',
        'inclusions',
        'exclusions',
        'status',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'price' => 'decimal:2',
        'start_date' => 'date',
        'end_date' => 'date',
        'inclusions' => 'array',
        'exclusions' => 'array',
        'duration_days' => 'integer',
        'max_capacity' => 'integer',
        'available_spots' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the bookings for the travel package.
     */
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    /**
     * Scope a query to only include active packages.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}