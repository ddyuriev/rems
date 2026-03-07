<?php

declare(strict_types=1);

namespace App\Orchid\Screens;

use App\Models\Building;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Screen;
use Orchid\Screen\TD;
use Orchid\Screen\Fields\Input;

use Orchid\Support\Facades\Layout;

class BuildingListScreen extends Screen
{
    public function query(): array
    {
        return [
            'buildings' => Building::with('complex')
                ->filters()
                ->defaultSort('id')
                ->paginate(),
        ];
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
            ]),
        ];
    }
}
