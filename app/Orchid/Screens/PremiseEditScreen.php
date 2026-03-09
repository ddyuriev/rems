<?php

declare(strict_types=1);

namespace App\Orchid\Screens;

use App\Models\Floor;
use Illuminate\Http\Request;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Screen;
use Orchid\Support\Color;
use Orchid\Support\Facades\Layout;
use Orchid\Support\Facades\Toast;
use Orchid\Screen\Fields\Relation;
use App\Models\Premise;
use Orchid\Screen\Fields\Matrix;
use Orchid\Screen\Fields\Upload;

class PremiseEditScreen extends Screen
{
    public ?Premise $premise = null;

    public function query(Premise $premise): iterable
    {
        if (is_array($premise->features)) {
            $formattedFeatures = [];
            foreach ($premise->features as $name => $value) {
                $formattedFeatures[] = [
                    'name'  => $name,
                    'value' => $value
                ];
            }
            $premise->features = $formattedFeatures;
        }

        return [
            'premise' => $premise->load('attachment'),
        ];
    }

    public function name(): ?string
    {
        return $this->premise->exists
            ? 'Редактирование квартиры'
            : 'Создание квартиры';
    }

    public function commandBar(): iterable
    {
        return [
            Button::make('Удалить')
                ->icon('bs.trash3')
                ->confirm('Вы уверены, что хотите удалить эту квартиру?')
                ->method('remove')
                ->canSee($this->premise->exists),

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
                Relation::make('premise.floor_id')
                    ->fromModel(Floor::class, 'number')
                    ->title('Этаж')
                    ->required(),

                Input::make('premise.number')
                    ->title('Номер')
                    ->placeholder('номер')
                    ->required(),

                Select::make('premise.type')
                    ->title('Тип')
                    ->options([
                        'apartment' => 'Апартаменты',
                        'studio' => 'Студия',
                        'penthouse' => 'Пентхаус',
                        'commercial' => 'Коммерческое',
                    ])
                    ->required(),

                Input::make('premise.rooms_count')
                    ->title('Количество комнат')
                    ->type('number')
                    ->step('1'),

                Input::make('premise.total_area')
                    ->title('Общая площадь')
                    ->type('number')
                    ->step('1'),

                Input::make('premise.living_area')
                    ->title('Жилая площадь')
                    ->type('number')
                    ->step('1'),

                Input::make('premise.kitchen_area')
                    ->title('Площадь кухни')
                    ->type('number')
                    ->step('1'),

                Select::make('premise.status')
                    ->title('Статус')
                    ->options([
                        'available' => 'Доступно',
                        'reserved' => 'Зарезервированно',
                        'sold' => 'Продано',
                        'not_for_sale' => 'Не для продажи',
                    ])
                    ->required(),


                Input::make('premise.base_price')
                    ->title('Базовая цена')
                    ->type('number')
                    ->step('1'),

                Input::make('premise.discounted_price')
                    ->title('Цена со скидкой')
                    ->type('number')
                    ->step('1'),

                Input::make('premise.price_per_meter')
                    ->title('Цена за метр кв.')
                    ->type('number')
                    ->step('1'),

                Matrix::make('premise.features')
                    ->title('Дополнительные характеристики')
                    ->columns([
                        'Характеристика' => 'name',
                        'Значение' => 'value',
                    ])
                    ->fields([
                        'name'  => Input::make(),
                        'value' => Input::make(),
                    ]),

                Upload::make('premise.attachment')
                    ->title('Галлерея')
                    ->groups('premises_gallery')
                    ->multiple()
                    ->maxFiles(10)
                    ->path('premises_gallery'),

                Upload::make('premise.attachment')
                    ->title('Планировка')
                    ->groups('premises_plans')
                    ->maxFiles(1)
                    ->path('premises_plans'),


            ]),
        ];
    }

    public function save(Premise $premise, Request $request)
    {
        $validated = $request->validate([
            'premise.floor_id' => ['required', 'exists:floors,id'],
            'premise.number' => ['required', 'numeric', 'min:0', 'max:10000'],
            'premise.type' => ['required', 'in:apartment,studio,penthouse,commercial'],
            'premise.rooms_count' => ['required', 'integer', 'min:0', 'max:255'],
            'premise.total_area' => ['required', 'numeric', 'min:0'],
            'premise.living_area' => ['required', 'numeric', 'min:0'],
            'premise.kitchen_area' => ['required', 'numeric', 'min:0'],
            'premise.status' => ['required', 'in:available,reserved,sold,not_for_sale'],
            'premise.base_price' => ['required', 'numeric', 'min:0'],
            'premise.discounted_price' => ['nullable', 'numeric', 'min:0'],
            'premise.price_per_meter' => ['required', 'numeric', 'min:0'],
        ]);

        if ($features = $request->input('premise.features')) {
            $validated['premise']['features'] = collect($features)->pluck('value', 'name')->toArray();
        }

        $premise->fill($validated['premise'])->save();

        $premise->attachments()->sync(
            $request->input('premise.attachment', [])
        );


        Toast::info('Квартира сохранена.');

        return redirect()->route('platform.premise.list');
    }

    public function remove(Premise $premise)
    {
        $premise->delete();

        Toast::info('Квартира удалена.');

        return redirect()->route('platform.premise.list');
    }
}
