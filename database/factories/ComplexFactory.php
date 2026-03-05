<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Complex;
use Illuminate\Database\Eloquent\Factories\Factory;

class ComplexFactory extends Factory
{
    protected $model = Complex::class;

    public function definition(): array
    {
        $statuses = ['planning', 'construction', 'completed'];

        return [
            'name' => $this->faker->company() . ' ' . $this->faker->randomElement(['Парк', 'Хаус', 'Сити', 'Плаза']),
            'description' => $this->faker->paragraphs(3, true),
            'address' => $this->faker->address(),
            'status' => $this->faker->randomElement($statuses),
            'latitude' => $this->faker->latitude(55.7, 55.8),
            'longitude' => $this->faker->longitude(37.5, 37.7),
        ];
    }
}
