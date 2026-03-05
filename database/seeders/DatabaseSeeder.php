<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Building;
use App\Models\Complex;
use App\Models\Floor;
use App\Models\Section;
use Faker\Factory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Premise;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        $faker = Factory::create();

        Complex::factory(3)
            ->create()
            ->each(function ($complex) use ($faker) {
                Building::factory()
                    ->count(rand(4, 7))
                    ->forComplex($complex->id)
                    ->create()
                    ->each(function ($building) use ($faker) {
                        Section::factory()
                            ->count(rand(1, 4))
                            ->forBuilding($building->id)
                            ->create()
                            ->each(function ($section) use ($building, $faker) {
                                $belongsToSection = $faker->boolean(70);

                                if ($belongsToSection) {
                                    Floor::factory()
                                        ->count(rand(4, 8))
                                        ->forSection($section)
                                        ->create();
                                } else {
                                    Floor::factory()
                                        ->count(rand(4, 20))
                                        ->forBuilding($building)
                                        ->create();
                                }
                            });
                    });
            });

        Floor::all()->each(function ($floor) {
            Premise::factory()
                ->count($floor->apartments_count)
                ->create([
                    'floor_id' => $floor->id,
                ]);
        });

        $this->command->info('Все тестовые данные успешно созданы!');
        $this->command->info('Комплексов: ' . Complex::count());
        $this->command->info('Зданий: ' . Building::count());
        $this->command->info('Секций: ' . Section::count());
        $this->command->info('Этажей: ' . Floor::count());
        $this->command->info('Помещений: ' . Premise::count());
    }
}
