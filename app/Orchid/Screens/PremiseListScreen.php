<?php

declare(strict_types=1);

namespace App\Orchid\Screens;

use App\Models\Premise;
use App\Orchid\Filters\AreaRangeFilter;
use App\Orchid\Filters\BuildingFilter;
use App\Orchid\Filters\ComplexFilter;
use App\Orchid\Filters\DiscountPriceRangeFilter;
use App\Orchid\Filters\FloorNumberRangeFilter;
use App\Orchid\Filters\PriceRangeFilter;
use App\Orchid\Filters\SectionFilter;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\DropDown;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Screen;
use Orchid\Screen\TD;
use Orchid\Support\Facades\Layout;
use Orchid\Support\Facades\Toast;


class PremiseListScreen extends Screen
{
    public function query(): iterable
    {
        $query = Premise::query()
            ->leftJoin('floors', 'floors.id', '=', 'premises.floor_id')
            ->leftJoin('sections', 'sections.id', '=', 'floors.section_id')
            ->leftJoin('buildings', function($join) {
                $join->on('buildings.id', '=', 'sections.building_id')
                    ->orOn('buildings.id', '=', 'floors.building_id');
            })
            ->leftJoin('complexes', 'complexes.id', '=', 'buildings.complex_id')
            ->select([
                'premises.*',
                'floors.number as floor_number',
                'complexes.name as complex_name',
                'buildings.name as building_name',
                'sections.name as section_name'
            ])
            ->filters();

        $sort = request()->input('sort', 'premises.id');
        $direction = 'asc';

        if (str_starts_with($sort, '-')) {
            $direction = 'desc';
            $sort = ltrim($sort, '-');
        }

        $columns = [
            'id' => 'premises.id',
            'floor_number' => 'floors.number',
        ];

        if (isset($columns[$sort])) {
            $query->orderBy($columns[$sort], $direction);
        }

        return [
            'premises' => $query->paginate(),
        ];
    }

    public function name(): string
    {
        return 'Помещения(квартиры)';
    }

    public function commandBar(): array
    {
        return [
            Link::make('Создать')
                ->icon('plus')
                ->route('platform.premise.create'),
        ];
    }

    public function layout(): array
    {
        return [
            Layout::selection([
                AreaRangeFilter::class,
                PriceRangeFilter::class,
                DiscountPriceRangeFilter::class,
                FloorNumberRangeFilter::class,
                ComplexFilter::class,
                BuildingFilter::class,
                SectionFilter::class
            ]),

            Layout::table('premises', [
                TD::make('id', 'ID')
                    ->sort()
                    ->render(fn(Premise $premise) => Link::make((string)$premise->id)
                        ->route('platform.premise.edit', $premise)
                    ),

                TD::make('floor_number', 'Этаж')
                    ->sort()
                    ->render(fn(Premise $premise) => $premise->floor_number ?? '—'),

                TD::make('number', 'Номер квартиры')
                    ->filter(Input::make()),

                TD::make('type', 'Тип')
                    ->filter(
                        Select::make()
                            ->empty('Все типы')
                            ->options([
                                'apartment' => 'Апартаменты',
                                'studio' => 'Студия',
                                'penthouse' => 'Пентхаус',
                                'commercial' => 'Коммерческое',
                            ])
                    )
                    ->render(fn(Premise $premise) => $premise->type),

                TD::make('complex_name', 'Комплекс'),

                TD::make('building_name', 'Здание'),

                TD::make('section_name', 'Секция'),

                TD::make('rooms_count', 'Количество комнат')
                    ->sort()
                    ->filter(Input::make()),

                TD::make('total_area', 'Общая площадь')
                    ->sort(),

                TD::make('status', 'Статус')
                    ->filter(
                        Select::make()
                            ->empty('Все статусы')
                            ->options([
                                'available' => 'Доступно',
                                'reserved' => 'Зарезервированно',
                                'sold' => 'Продано',
                                'not_for_sale' => 'Не для продажи',
                            ])
                    )
                    ->render(fn(Premise $premise) => $premise->status),

                TD::make('base_price', 'Базовая цена')
                    ->sort(),

                TD::make('discounted_price', 'Цена со скидкой')
                    ->sort(),

                TD::make('actions', 'Действия')
                    ->align(TD::ALIGN_CENTER)
                    ->render(fn(Premise $premise) => DropDown::make()
                        ->icon('bs.three-dots-vertical')
                        ->list([
                            Link::make('Редактировать')
                                ->icon('bs.pencil')
                                ->route('platform.premise.edit', $premise),

                            Button::make('Удалить')
                                ->icon('bs.trash3')
                                ->confirm('Удалить помещение?')
                                ->method('remove', [
                                    'premise' => $premise->id
                                ])
                        ])
                    ),

            ]),
        ];
    }

    public function remove(Premise $premise)
    {
        $premise->delete();
        Toast::info('Помещение удалено.');
    }
}
