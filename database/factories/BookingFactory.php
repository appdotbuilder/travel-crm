<?php

namespace Database\Factories;

use App\Models\Booking;
use App\Models\Client;
use App\Models\TravelPackage;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Booking>
 */
class BookingFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var class-string<\App\Models\Booking>
     */
    protected $model = Booking::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $totalAmount = $this->faker->randomFloat(2, 500, 8000);
        $amountPaid = $this->faker->randomFloat(2, 0, $totalAmount);
        $amountPending = $totalAmount - $amountPaid;

        // Determine payment status based on amounts
        if ($amountPaid == 0.0) {
            $paymentStatus = 'pending';
        } elseif ($amountPaid < $totalAmount) {
            $paymentStatus = 'partial';
        } else {
            $paymentStatus = 'paid';
        }

        return [
            'booking_reference' => 'TRV-' . strtoupper($this->faker->bothify('????####')),
            'client_id' => Client::factory(),
            'travel_package_id' => TravelPackage::factory(),
            'booking_date' => $this->faker->dateTimeBetween('-3 months', 'now'),
            'number_of_travelers' => $this->faker->numberBetween(1, 8),
            'total_amount' => $totalAmount,
            'amount_paid' => $amountPaid,
            'amount_pending' => $amountPending,
            'payment_status' => $paymentStatus,
            'booking_status' => $this->faker->randomElement(['confirmed', 'pending', 'cancelled', 'completed']),
            'special_requirements' => $this->faker->optional()->paragraph(),
            'notes' => $this->faker->optional()->paragraph(),
        ];
    }

    /**
     * Indicate that the booking is confirmed.
     */
    public function confirmed(): static
    {
        return $this->state(fn (array $attributes) => [
            'booking_status' => 'confirmed',
        ]);
    }

    /**
     * Indicate that the booking is fully paid.
     */
    public function paid(): static
    {
        return $this->state(function (array $attributes) {
            return [
                'amount_paid' => $attributes['total_amount'],
                'amount_pending' => 0,
                'payment_status' => 'paid',
            ];
        });
    }

    /**
     * Indicate that the booking is pending payment.
     */
    public function pending(): static
    {
        return $this->state(fn (array $attributes) => [
            'amount_paid' => 0,
            'amount_pending' => $attributes['total_amount'],
            'payment_status' => 'pending',
            'booking_status' => 'pending',
        ]);
    }
}