<?php

declare(strict_types=1);

namespace Database\Factories\Domains\Reference\Models\Organization;

use App\Domains\Reference\Models\Organization\Organization;
use Illuminate\Database\Eloquent\Factories\Factory;

class OrganizationFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Organization::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'long_name' => $this->faker->name(),
            'short_name' => $this->faker->word(),
            'category' => $this->faker->numberBetween(1, 5),
            'is_active' => $this->faker->numberBetween(0, 1),
            'country_id' => $this->faker->numberBetween(1, 100),
            'is_oscar' => $this->faker->boolean(),
        ];
    }
}
