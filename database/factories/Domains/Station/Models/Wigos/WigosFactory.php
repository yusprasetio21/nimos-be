<?php

declare(strict_types=1);

namespace Database\Factories\Domains\Station\Models\Wigos;

use App\Domains\Station\Models\Wigos\Wigos;
use Illuminate\Database\Eloquent\Factories\Factory;

class WigosFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Wigos::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'usage_type_id' => $this->faker->numberBetween(1, 6),
            'sequence' => $this->faker->numberBetween(1, 99999),
        ];
    }
}
