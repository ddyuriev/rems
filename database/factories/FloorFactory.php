<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Floor;
use App\Models\Section;
use App\Models\Building;
use Illuminate\Database\Eloquent\Factories\Factory;

class FloorFactory extends Factory
{
    protected $model = Floor::class;

    public function definition(): array
    {
        return [
            'number' => $this->faker->numberBetween(1, 25),
            'apartments_count' => $this->faker->numberBetween(4, 12),
        ];
    }

    public function forSection(Section $section): static
    {
        return $this->state(fn (array $attributes) => [
            'section_id' => $section->id,
            'building_id' => null,
        ]);
    }

    public function forBuilding(Building $building): static
    {
        return $this->state(fn (array $attributes) => [
            'section_id' => null,
            'building_id' => $building->id,
        ]);
    }
}
