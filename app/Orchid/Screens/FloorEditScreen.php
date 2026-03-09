<?php

declare(strict_types=1);

namespace App\Orchid\Screens;

use App\Models\Building;
use App\Models\Floor;
use App\Models\Section;
use App\Rules\OnlyOneOf;
use Illuminate\Http\Request;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Screen;
use Orchid\Support\Color;
use Orchid\Support\Facades\Layout;
use Orchid\Support\Facades\Toast;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Fields\Upload;

class FloorEditScreen extends Screen
{
    public ?Floor $floor = null;

    public function query(Floor $floor): iterable
    {
        return [
            'floor' => $floor->load('attachment'),
        ];
    }

    public function name(): ?string
    {
        return $this->floor->exists
            ? 'Редактирование этажа'
            : 'Создание этажа';
    }

    public function commandBar(): iterable
    {
        return [
            Button::make('Удалить')
                ->icon('bs.trash3')
                ->confirm('Вы уверены, что хотите удалить этот этаж?')
                ->method('remove')
                ->canSee($this->floor->exists),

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
                Select::make('floor.section_id')
                    ->title('Секция')
                    ->fromModel(Section::class, 'name')
                    ->empty('Не выбрано'),

                Select::make('floor.building_id')
                    ->title('Здание(корпус)')
                    ->fromModel(Building::class, 'name')
                    ->empty('Не выбрано'),

                Input::make('floor.number')
                    ->title('Номер квартиры')
                    ->placeholder('Номер квартиры')
                    ->required(),

                Input::make('floor.apartments_count')
                    ->title('Количество квартир')
                    ->type('number')
                    ->step('1'),

                Upload::make('floor.attachment')
                    ->title('План этажа')
                    ->groups('floors')
                    ->maxFiles(1)
                    ->path('floors'),
            ]),
        ];
    }

    public function save(Floor $floor, Request $request)
    {
        $data = $request->validate([
            'floor.section_id' => ['nullable', 'exists:sections,id', new OnlyOneOf('section_id', 'building_id')],
            'floor.building_id' => ['nullable', 'exists:buildings,id'],
            'floor.number' => ['required', 'integer', 'min:-10', 'max:200'],
            'floor.apartments_count' => ['required', 'integer', 'min:0', 'max:10000'],
        ]);

        $floorData = $data['floor'];
        if (!empty($floorData['section_id'])) {
            $floorData['building_id'] = null;
        } else {
            $floorData['section_id'] = null;
        }

        $floor->fill($floorData)->save();

        $floor->attachments()->sync(
            $request->input('floor.attachment', [])
        );

        Toast::success('Этаж успешно сохранен');

        return redirect()->route('platform.floor.list');
    }

    public function remove(Floor $floor)
    {
        $floor->delete();

        Toast::info('Этаж удалён.');

        return redirect()->route('platform.floor.list');
    }
}
