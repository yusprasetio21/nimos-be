<?php

declare(strict_types=1);

namespace Database\Factories\Domains\Location\Models\Address;

use App\Domains\Location\Models\Address\Address;
use Illuminate\Database\Eloquent\Factories\Factory;

class AddressFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Address::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'name' => $this->faker->word(),
            'date_established' => $this->faker->date(),
            'date_closed' => $this->faker->date(),
            'station_type' => $this->faker->numberBetween(1, 5),
            'station_local_type_id' => $this->faker->numberBetween(1, 3),
            'station_usage_detail_type_id' => $this->faker->numberBetween(1, 6),
            'wigos_id' => $this->faker->numberBetween(1, 5),
            'wmo_region' => $this->faker->numberBetween(1, 5),
            'site_url' => $this->faker->url(),
            'other_url' => $this->faker->url(),
            'created_by' => $this->faker->numberBetween(3, 4),
            'updated_by' => $this->faker->numberBetween(3, 4),
        ];
    }
}
