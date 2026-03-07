<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Section;
use Illuminate\Database\Eloquent\Factories\Factory;

class SectionFactory extends Factory
{
    protected $model = Section::class;

    public function definition(): array
    {
        return [
            'name' => 'Секция №' . $this->faker->numberBetween(1, 10),
            'floors_count' => $this->faker->numberBetween(9, 25),
        ];
    }

    public function forBuilding(int $buildingId): static
    {
        return $this->state(fn (array $attributes) => [
            'building_id' => $buildingId,
        ]);
    }
}

