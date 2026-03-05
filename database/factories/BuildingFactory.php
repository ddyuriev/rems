<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Building;
use Illuminate\Database\Eloquent\Factories\Factory;

class BuildingFactory extends Factory
{
    protected $model = Building::class;

    public function definition(): array
    {
        return [
            'name' => 'Корпус ' . $this->faker->randomLetter(),
            'floors_count' => $this->faker->numberBetween(9, 25),
            'build_year' => $this->faker->numberBetween(2020, 2025),
        ];
    }

    public function forComplex(int $complexId): static
    {
        return $this->state(fn (array $attributes) => [
            'complex_id' => $complexId,
        ]);
    }
}
