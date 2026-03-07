<?php

declare(strict_types=1);

namespace App\Orchid\Screens;

use App\Models\Floor;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Screen;
use Orchid\Screen\TD;
use Orchid\Support\Facades\Layout;

class FloorListScreen extends Screen
{
    public function query(): array
    {
        return [
            'floors' => Floor::with(['building', 'section'])
                ->filters()
                ->defaultSort('id')
                ->paginate(),
        ];
    }

    public function name(): string
    {
        return 'Этажи';
    }

    public function commandBar(): array
    {
        return [
            Link::make('Создать')
                ->icon('plus')
                ->route('platform.floor.create'),
        ];
    }

    public function layout(): array
    {
        return [
            Layout::table('floors', [
                TD::make('id', 'ID')
                    ->sort()
                    ->render(fn(Floor $floor) => Link::make((string)$floor->id)
                        ->route('platform.floor.edit', $floor)
                    ),

                TD::make('building.name', 'Здание(корпус)'),

                TD::make('section.name', 'Секция'),

                TD::make('number', 'Номер')
                    ->sort()
                    ->filter(Input::make()),

                TD::make('apartments_count', 'Количество квартир на этаже')
                    ->sort()
                    ->filter(Input::make()),

            ]),
        ];
    }
}
