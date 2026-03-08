<?php

declare(strict_types=1);

namespace App\Orchid\Screens;

use App\Models\Floor;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\DropDown;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Screen;
use Orchid\Screen\TD;
use Orchid\Support\Facades\Layout;
use Orchid\Support\Facades\Toast;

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

                TD::make('actions', 'Действия')
                    ->align(TD::ALIGN_CENTER)
                    ->render(fn (Floor $floor) =>
                    DropDown::make()
                        ->icon('bs.three-dots-vertical')
                        ->list([
                            Link::make('Редактировать')
                                ->icon('bs.pencil')
                                ->route('platform.floor.edit', $floor),

                            Button::make('Удалить')
                                ->icon('bs.trash3')
                                ->confirm('Удалить этаж?')
                                ->method('remove', [
                                    'floor' => $floor->id
                                ])
                        ])
                    ),

            ]),
        ];
    }

    public function remove(Floor $floor)
    {
        $floor->delete();
        Toast::info('Этаж удалён.');
    }
}
