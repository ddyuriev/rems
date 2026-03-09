<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Building;
use App\Models\Complex;
use App\Models\Floor;
use App\Models\Premise;
use App\Models\Section;
use Faker\Factory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Orchid\Attachment\Models\Attachment;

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


        $complexes = Complex::all();
        $complexesImages = [
            database_path('seeders/images/complexes/complex1.jpg'),
            database_path('seeders/images/complexes/complex2.jpg'),
            database_path('seeders/images/complexes/complex3.jpg'),
            database_path('seeders/images/complexes/complex4.jpg'),
            database_path('seeders/images/complexes/complex5.jpg'),
            database_path('seeders/images/complexes/complex6.jpg'),
            database_path('seeders/images/complexes/complex7.jpg'),
            database_path('seeders/images/complexes/complex8.jpg'),
            database_path('seeders/images/complexes/complex9.jpg'),
        ];

        $complexesImageGroups = array_chunk($complexesImages, 3);

        foreach ($complexes as $index => $complex) {

            $complexImagesAux = $complexesImageGroups[$index] ?? [];

            foreach ($complexImagesAux as $filePath) {
                $filename = basename($filePath);
                $relativeDir = 'complexes/';

                Storage::disk('public')->put(
                    $relativeDir . $filename,
                    file_get_contents($filePath)
                );


                $attachment = $this->createAttachment($filename, $filePath, $relativeDir,'complexes');
                $complex->attachment()->syncWithoutDetaching([$attachment->id]);
            }
        }


        $floors = Floor::all();
        $floorsImages = [
            database_path('seeders/images/floors/floor01.jpg'),
            database_path('seeders/images/floors/floor02.jpg'),
            database_path('seeders/images/floors/floor03.jpg'),
            database_path('seeders/images/floors/floor04.jpg'),
            database_path('seeders/images/floors/floor05.jpg'),
            database_path('seeders/images/floors/floor06.jpg'),
            database_path('seeders/images/floors/floor07.jpg'),
            database_path('seeders/images/floors/floor08.jpg'),
            database_path('seeders/images/floors/floor09.jpg'),
            database_path('seeders/images/floors/floor10.jpg'),
            database_path('seeders/images/floors/floor11.jpg'),
            database_path('seeders/images/floors/floor12.jpg'),
            database_path('seeders/images/floors/floor13.jpg'),
            database_path('seeders/images/floors/floor14.jpg'),
            database_path('seeders/images/floors/floor15.jpg'),
        ];
        foreach ($floors as $floor) {

            $filePath = $floorsImages[array_rand($floorsImages)];


            $filename = basename($filePath);
            $relativeDir = 'floors/';
            $fullStoragePath = $relativeDir . $filename;

            if (!Storage::disk('public')->exists($fullStoragePath)) {
                Storage::disk('public')->put(
                    $fullStoragePath,
                    file_get_contents($filePath)
                );
            }

            $attachment = $this->createAttachment($filename, $filePath, $relativeDir,'floors');
            $floor->attachment()->syncWithoutDetaching([$attachment->id]);
        }


        $premises =  Premise::all();
        $premisesImages = [
            database_path('seeders/images/premises_gallery/premise_01.jpg'),
            database_path('seeders/images/premises_gallery/premise_02.jpg'),
            database_path('seeders/images/premises_gallery/premise_03.jpg'),
            database_path('seeders/images/premises_gallery/premise_04.jpg'),
            database_path('seeders/images/premises_gallery/premise_05.jpg'),
            database_path('seeders/images/premises_gallery/premise_06.jpg'),
            database_path('seeders/images/premises_gallery/premise_07.jpg'),
            database_path('seeders/images/premises_gallery/premise_08.jpg'),
            database_path('seeders/images/premises_gallery/premise_09.jpg'),
            database_path('seeders/images/premises_gallery/premise_10.jpg'),
            database_path('seeders/images/premises_gallery/premise_11.jpg'),
            database_path('seeders/images/premises_gallery/premise_12.jpg'),
            database_path('seeders/images/premises_gallery/premise_13.jpg'),
            database_path('seeders/images/premises_gallery/premise_14.jpg'),
            database_path('seeders/images/premises_gallery/premise_15.jpg'),
            database_path('seeders/images/premises_gallery/premise_16.jpg'),
            database_path('seeders/images/premises_gallery/premise_17.jpg'),
            database_path('seeders/images/premises_gallery/premise_18.jpg'),
            database_path('seeders/images/premises_gallery/premise_19.jpg'),
            database_path('seeders/images/premises_gallery/premise_20.jpg'),
            database_path('seeders/images/premises_gallery/premise_21.jpg'),
            database_path('seeders/images/premises_gallery/premise_22.jpg'),
            database_path('seeders/images/premises_gallery/premise_23.jpg'),
            database_path('seeders/images/premises_gallery/premise_24.jpg'),
            database_path('seeders/images/premises_gallery/premise_25.jpg'),
            database_path('seeders/images/premises_gallery/premise_26.jpg'),
            database_path('seeders/images/premises_gallery/premise_27.jpg'),
            database_path('seeders/images/premises_gallery/premise_28.jpg'),
            database_path('seeders/images/premises_gallery/premise_29.jpg'),
        ];

        $premisesPlansImages = [
            database_path('seeders/images/premises_plans/premise_plan_01.jpg'),
            database_path('seeders/images/premises_plans/premise_plan_02.jpg'),
            database_path('seeders/images/premises_plans/premise_plan_03.jpg'),
            database_path('seeders/images/premises_plans/premise_plan_04.jpg'),
            database_path('seeders/images/premises_plans/premise_plan_05.jpg'),
            database_path('seeders/images/premises_plans/premise_plan_06.jpg'),
            database_path('seeders/images/premises_plans/premise_plan_07.jpg'),
            database_path('seeders/images/premises_plans/premise_plan_08.jpg'),
            database_path('seeders/images/premises_plans/premise_plan_09.jpg'),
            database_path('seeders/images/premises_plans/premise_plan_10.jpg'),
            database_path('seeders/images/premises_plans/premise_plan_11.jpg'),
            database_path('seeders/images/premises_plans/premise_plan_12.jpg'),
        ];

        foreach ($premises as $premise) {

            for ($i = 1; $i <= 4; $i++) {
                $filePath = $premisesImages[array_rand($premisesImages)];

                $filename = basename($filePath);
                $relativeDir = 'premises_gallery/';
                $fullStoragePath = $relativeDir . $filename;

                if (!Storage::disk('public')->exists($fullStoragePath)) {
                    Storage::disk('public')->put(
                        $fullStoragePath,
                        file_get_contents($filePath)
                    );
                }

                $attachment = $this->createAttachment($filename, $filePath, $relativeDir,'premises_gallery');
                $premise->attachment()->syncWithoutDetaching([$attachment->id]);
            }


            $filePath = $premisesPlansImages[array_rand($premisesPlansImages)];

            $filename = basename($filePath);
            $relativeDir = 'premises_plans/';
            $fullStoragePath = $relativeDir . $filename;

            if (!Storage::disk('public')->exists($fullStoragePath)) {
                Storage::disk('public')->put(
                    $fullStoragePath,
                    file_get_contents($filePath)
                );
            }

            $attachment = $this->createAttachment($filename, $filePath, $relativeDir,'premises_plans');
            $premise->attachment()->syncWithoutDetaching([$attachment->id]);

        }



        $this->command->info('Все тестовые данные успешно созданы!');
        $this->command->info('Комплексов: ' . Complex::count());
        $this->command->info('Зданий: ' . Building::count());
        $this->command->info('Секций: ' . Section::count());
        $this->command->info('Этажей: ' . Floor::count());
        $this->command->info('Помещений: ' . Premise::count());
    }

    private function createAttachment(string $filename, string $filePath, string $relativeDir,string $group) :Attachment
    {
        return Attachment::create([
            'name' => pathinfo($filename, PATHINFO_FILENAME),
            'original_name' => $filename,
            'mime' => 'image/jpeg',
            'extension' => 'jpg',
            'size' => filesize($filePath),
            'path' => $relativeDir,
            'disk' => 'public',
            'group' => $group,
            'hash' => md5_file($filePath),
        ]);
    }
}
