<?php

declare(strict_types=1);

namespace App\Orchid\Screens;

use App\Models\Building;
use App\Models\Section;
use Illuminate\Http\Request;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Screen;
use Orchid\Support\Color;
use Orchid\Support\Facades\Layout;
use Orchid\Support\Facades\Toast;
use Orchid\Screen\Fields\Relation;

class SectionEditScreen extends Screen
{
    public ?Section $section = null;

    public function query(Section $section): iterable
    {
        return [
            'section' => $section,
        ];
    }

    public function name(): ?string
    {
        return $this->section->exists
            ? 'Редактирование секции'
            : 'Создание секции';
    }

    public function commandBar(): iterable
    {
        return [
            Button::make('Удалить')
                ->icon('bs.trash3')
                ->confirm('Вы уверены, что хотите удалить эту секцию?')
                ->method('remove')
                ->canSee($this->section->exists),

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
                Relation::make('section.building_id')
                    ->fromModel(Building::class, 'name')
                    ->title('Здание(корпус)')
                    ->required(),

                Input::make('section.name')
                    ->title('Название')
                    ->placeholder('Название секции')
                    ->required(),

                Input::make('section.floors_count')
                    ->title('Количество этажей')
                    ->type('number')
                    ->step('1'),
            ]),
        ];
    }

    public function save(Section $section, Request $request)
    {
        $validated = $request->validate([
            'section.building_id' => ['required', 'exists:buildings,id'],
            'section.name' => ['required', 'string', 'max:255'],
            'section.floors_count' => ['required', 'numeric', 'min:0', 'max:255'],
        ]);

        $section->fill($validated['section'])->save();

        Toast::info('Секция сохранена.');

        return redirect()->route('platform.section.list');
    }

    public function remove(Section $section)
    {
        $section->delete();

        Toast::info('Секция удалена.');

        return redirect()->route('platform.section.list');
    }
}
