<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\CompanyVersion>
 */
class CompanyVersionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'company_id' => null,
            'version' => 1,
            'name' => $this->faker->company(),
            'edrpou' => null,
            'address' => sprintf(
                '%s,Україна,м.%s,вул.%s,%s',
                $this->faker->postcode(),
                $this->faker->city(),
                $this->faker->streetName(),
                $this->faker->buildingNumber()
            ),
        ];
    }
}
