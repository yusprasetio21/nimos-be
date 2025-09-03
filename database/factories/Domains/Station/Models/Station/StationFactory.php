<?php

declare(strict_types=1);

namespace Database\Factories\Domains\Station\Models\Station;

use App\Domains\Station\Models\Station\Station;
use App\Domains\Station\Models\Wigos\Wigos;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Lottery;

class StationFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Station::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'identifier' => $this->faker->word(),
            'name' => $this->faker->word(),
            'date_established' => $this->faker->dateTime(),
            'date_closed' => Lottery::odds(2, 10)->winner(fn () => $this->faker->dateTime())->loser(fn () => null),
            'station_type_id' => $this->faker->numberBetween(1, 3),
            'station_local_type_id' => $this->faker->numberBetween(1, 3),
            'usage_type_id' => $this->faker->numberBetween(1, 6),
            'wigos_id' => Wigos::factory()->create(),
            'wmo_region_type_id' => 3,
            'station_url' => $this->faker->url(),
            'other_url' => $this->faker->url(),
            'created_by' => $this->faker->numberBetween(3, 4),
            'updated_by' => $this->faker->numberBetween(3, 4),
        ];
    }
}
