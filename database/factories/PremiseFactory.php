<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Floor;
use App\Models\Premise;
use Illuminate\Database\Eloquent\Factories\Factory;

class PremiseFactory extends Factory
{
    protected $model = Premise::class;

    public function definition(): array
    {
        $type = $this->faker->randomElement(['apartment', 'studio', 'penthouse', 'commercial']);
        $totalArea = $this->getAreaByType($type);
        $basePrice = $this->getBasePriceByType($type);

        return [
            'number' => (string)$this->faker->unique()->numberBetween(1, 5000),
            'type' => $type,
            'rooms_count' => $this->getRoomsCountByType($type, $totalArea),
            'total_area' => $totalArea,
            'living_area' => $totalArea * $this->faker->numberBetween(50, 70) / 100,
            'kitchen_area' => $this->faker->numberBetween(6, 15),
            'status' => $this->faker->randomElement(['available', 'reserved', 'sold', 'not_for_sale']),
            'base_price' => $basePrice,
            'discounted_price' => $this->faker->optional(0.3)->numberBetween($basePrice * 0.8, $basePrice * 0.95),
            'price_per_meter' => round($basePrice / $totalArea, 2),
            'features' => json_encode($this->getRandomFeatures()),
        ];
    }

    private function getAreaByType(string $type): float
    {
        return match ($type) {
            'studio' => $this->faker->numberBetween(25, 40),
            'apartment' => $this->faker->numberBetween(45, 120),
            'penthouse' => $this->faker->numberBetween(100, 200),
            'commercial' => $this->faker->numberBetween(50, 300),
        };
    }

    private function getBasePriceByType(string $type): float
    {
        $prices = [
            'studio' => 5000000,
            'apartment' => 8000000,
            'penthouse' => 15000000,
            'commercial' => 12000000,
        ];

        return $this->faker->numberBetween($prices[$type] * 0.9, $prices[$type] * 1.3);
    }

    private function getRoomsCountByType(string $type, float $totalArea): float
    {
        return match ($type) {
            'apartment' => $this->faker->numberBetween(2, 4),
            'studio' => 1,
            'penthouse' => $this->faker->numberBetween(3, 5),
            'commercial' => 0,
        };
    }

    private function getRandomFeatures(): array
    {
        $features = [];

        if ($this->faker->boolean(70)) {
            $features['balcony'] = true;
            $features['balcony_type'] = $this->faker->randomElement(['open', 'closed']);
            $features['balcony_area'] = $this->faker->numberBetween(3, 8);
        }

        if ($this->faker->boolean(30)) {
            $features['loggia'] = true;
            $features['loggia_area'] = $this->faker->numberBetween(4, 10);
        }

        $features['view'] = $this->faker->randomElement(['yard', 'street', 'park', 'city', 'river']);
        $features['bathroom'] = $this->faker->randomElement(['separate', 'combined']);
        $features['wc_count'] = $this->faker->numberBetween(1, 2);
        $features['ceiling_height'] = $this->faker->randomElement([2.5, 2.7, 3.0, 3.2]);
        $features['renovation'] = $this->faker->randomElement(['none', 'cosmetic', 'designer']);

        return $features;
    }
}
