<?php

namespace Database\Factories;

use App\Models\TravelPackage;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\TravelPackage>
 */
class TravelPackageFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var class-string<\App\Models\TravelPackage>
     */
    protected $model = TravelPackage::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $destinations = [
            'Paris, France',
            'Tokyo, Japan',
            'Bali, Indonesia',
            'Santorini, Greece',
            'Maldives',
            'Swiss Alps, Switzerland',
            'Tuscany, Italy',
            'Kyoto, Japan',
            'Banff, Canada',
            'Machu Picchu, Peru'
        ];

        $packageNames = [
            'Romantic Getaway',
            'Adventure Explorer',
            'Cultural Discovery',
            'Luxury Escape',
            'Family Fun',
            'Honeymoon Special',
            'Business Retreat',
            'Solo Traveler',
            'Group Adventure',
            'Wellness Retreat'
        ];

        $startDate = $this->faker->dateTimeBetween('now', '+6 months');
        $endDate = (clone $startDate)->modify('+' . $this->faker->numberBetween(3, 21) . ' days');
        $maxCapacity = $this->faker->numberBetween(10, 50);

        return [
            'name' => $this->faker->randomElement($packageNames) . ' - ' . $this->faker->randomElement($destinations),
            'description' => $this->faker->paragraphs(3, true),
            'destination' => $this->faker->randomElement($destinations),
            'duration_days' => $this->faker->numberBetween(3, 21),
            'price' => $this->faker->randomFloat(2, 500, 5000),
            'max_capacity' => $maxCapacity,
            'available_spots' => $this->faker->numberBetween(0, $maxCapacity),
            'start_date' => $startDate,
            'end_date' => $endDate,
            'inclusions' => $this->faker->randomElements([
                'Accommodation',
                'Meals',
                'Transportation',
                'Tour Guide',
                'Entry Tickets',
                'Airport Transfer',
                'Travel Insurance',
                'WiFi Access'
            ], $this->faker->numberBetween(3, 6)),
            'exclusions' => $this->faker->randomElements([
                'Personal Expenses',
                'Tips',
                'Alcoholic Beverages',
                'Spa Services',
                'Optional Tours',
                'Laundry',
                'Phone Calls'
            ], $this->faker->numberBetween(2, 4)),
            'status' => $this->faker->randomElement(['active', 'inactive', 'full', 'cancelled']),
        ];
    }

    /**
     * Indicate that the package is active.
     */
    public function active(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'active',
        ]);
    }

    /**
     * Indicate that the package is full.
     */
    public function full(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'full',
            'available_spots' => 0,
        ]);
    }
}