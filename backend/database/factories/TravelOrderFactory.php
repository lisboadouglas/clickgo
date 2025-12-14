<?php

namespace Database\Factories;

use Carbon\Carbon;
use App\Models\User;
use App\Models\TravelOrder;
use App\Enums\TravelOrderStatus;

use function Symfony\Component\Clock\now;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\TravelOrder>
 */
class TravelOrderFactory extends Factory
{
    protected $model = TravelOrder::class;
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'destination' => $this->faker->city,
            'departure_date' => Carbon::now()->addDays(3),
            'return_date' => Carbon::now()->addDays(7),
            'status' => TravelOrderStatus::REQUESTED,
        ];
    }
}
