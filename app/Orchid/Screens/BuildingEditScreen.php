<?php

declare(strict_types=1);

namespace App\Orchid\Screens;

use App\Models\Building;
use Illuminate\Http\Request;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Screen;
use Orchid\Support\Color;
use Orchid\Support\Facades\Layout;
use Orchid\Support\Facades\Toast;
use App\Models\Complex;
use Orchid\Screen\Fields\Relation;

class BuildingEditScreen extends Screen
{
    public ?Building $building = null;

    public function query(Building $building): iterable
    {
        return [
            'building' => $building,
        ];
    }

    public function name(): ?string
    {
        return $this->building->exists
            ? 'Редактирование здания'
            : 'Создание здания';
    }

    public function commandBar(): iterable
    {
        return [
            Button::make('Удалить')
                ->icon('bs.trash3')
                ->confirm('Вы уверены, что хотите удалить это здание?')
                ->method('remove')
                ->canSee($this->building->exists),

            Button::make('Сохранить')
                ->icon('bs.check-circle')
                ->type(Color::SUCCESS)
                ->method('save'),
        ];
    }

    public function layout(): iterable
    {
        return [
            Layout::rows([
                Relation::make('building.complex_id')
                    ->fromModel(Complex::class, 'name')
                    ->title('Жилой комплекс')
                    ->required(),

                Input::make('building.name')
                    ->title('Название')
                    ->placeholder('Название здания')
                    ->required(),

                Input::make('building.floors_count')
                    ->title('Количество этажей')
                    ->type('number')
                    ->step('1'),

                Input::make('building.build_year')
                    ->title('Год постройки')
                    ->type('number')
                    ->step('1'),
            ]),
        ];
    }

    public function save(Building $building, Request $request)
    {
        $validated = $request->validate([
            'building.complex_id' => ['required', 'exists:complexes,id'],
            'building.name' => ['required', 'string', 'max:255'],
            'building.floors_count' => ['required', 'numeric', 'min:0', 'max:255'],
            'building.build_year' => ['required', 'numeric', 'min:1901', 'max:2155'],
        ]);

        $building->fill($validated['building'])->save();

        Toast::info('Здание сохранено.');

        return redirect()->route('platform.building.list');
    }

    public function remove(Building $building)
    {
        $building->delete();

        Toast::info('Здание удалено.');

        return redirect()->route('platform.building.list');
    }
}
