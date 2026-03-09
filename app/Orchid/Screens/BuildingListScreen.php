<?php

declare(strict_types=1);

namespace App\Orchid\Screens;

use App\Models\Building;
use Illuminate\Support\Facades\Cache;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\DropDown;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Screen;
use Orchid\Screen\TD;
use Orchid\Screen\Fields\Input;

use Orchid\Support\Facades\Layout;
use Orchid\Support\Facades\Toast;

class BuildingListScreen extends Screen
{
    public function query(): array
    {
        $filters = request()->all();
        $cacheKey = 'buildings_list_' . md5(json_encode($filters));

        $buildings = Cache::tags(['buildings', 'buildings_list_'])
            ->remember($cacheKey, 3600, function () {
                return Building::with('complex')->filters()->paginate();
            });

        return ['buildings' => $buildings];
    }

    public function name(): string
    {
        return 'Здания (корпуса)';
    }

    public function commandBar(): array
    {
        return [
            Link::make('Создать')
                ->icon('plus')
                ->route('platform.building.create'),
        ];
    }

    public function layout(): array
    {
        return [
            Layout::table('buildings', [
                TD::make('id', 'ID')
                    ->sort()
                    ->render(fn(Building $building) => Link::make((string)$building->id)
                        ->route('platform.building.edit', $building)
                    ),

                TD::make('complex.name', 'Комплекс'),

                TD::make('name', 'Название')
                    ->sort()
                    ->filter(Input::make())
                    ->render(fn (Building $building) =>
                    Link::make($building->name)
                        ->route('platform.building.edit', $building)
                    ),

                TD::make('floors_count', 'Количество этажей')
                    ->sort()
                    ->filter(Input::make()),

                TD::make('build_year', 'Год постройки')
                    ->sort()
                    ->filter(Input::make()),


                TD::make('actions', 'Действия')
                    ->align(TD::ALIGN_CENTER)
                    ->render(fn (Building $building) =>
                    DropDown::make()
                        ->icon('bs.three-dots-vertical')
                        ->list([
                            Link::make('Редактировать')
                                ->icon('bs.pencil')
                                ->route('platform.building.edit', $building),

                            Button::make('Удалить')
                                ->icon('bs.trash3')
                                ->confirm('Удалить здание?')
                                ->method('remove', [
                                    'building' => $building->id
                                ])
                        ])
                    ),
            ]),
        ];
    }

    public function remove(Building $building)
    {
        $building->delete();
        Toast::info('Здание удалено.');
    }

}
