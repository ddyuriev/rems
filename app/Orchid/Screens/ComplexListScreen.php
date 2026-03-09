<?php

declare(strict_types=1);

namespace App\Orchid\Screens;

use App\Models\Complex;
use Illuminate\Support\Facades\Cache;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\DropDown;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Screen;
use Orchid\Screen\TD;
use Orchid\Support\Facades\Layout;
use Orchid\Support\Facades\Toast;

class ComplexListScreen extends Screen
{
    public function query(): array
    {
        $filters = request()->all();
        $cacheKey = 'complexes_list_' . md5(json_encode($filters));

        $complexes = Cache::tags(['complexes', 'complexes_list'])
            ->remember($cacheKey, 3600, function () {
                return Complex::filters()->paginate();
            });

        return ['complexes' => $complexes];
    }

    public function name(): string
    {
        return 'Жилые комплексы';
    }

    public function commandBar(): array
    {
        return [
            Link::make('Создать')
                ->icon('plus')
                ->route('platform.complex.create'),
        ];
    }

    public function layout(): array
    {
        return [
            Layout::table('complexes', [
                TD::make('id', 'ID')
                    ->sort()
                    ->filter(Input::make('id'))
                    ->render(fn(Complex $complex) => Link::make((string)$complex->id)
                        ->route('platform.complex.edit', $complex)
                    ),

                TD::make('name', 'Название')
                    ->sort()
                    ->filter(Input::make())
                    ->render(fn (Complex $complex) =>
                        Link::make($complex->name)
                            ->route('platform.complex.edit', $complex)
                    ),

                TD::make('address', 'Адрес')
                    ->sort()
                    ->filter(Input::make()),

                TD::make('status', 'Статус')
                    ->sort()
                    ->filter(
                        Select::make()
                            ->empty('Все статусы')
                            ->options([
                                'planning' => 'Планируется',
                                'construction' => 'Строится',
                                'completed' => 'Сдан',
                            ])
                    )
                    ->render(fn (Complex $complex) => $complex->status),


                TD::make('actions', 'Действия')
                    ->align(TD::ALIGN_CENTER)
                    ->render(fn (Complex $complex) =>
                    DropDown::make()
                        ->icon('bs.three-dots-vertical')
                        ->list([
                            Link::make('Редактировать')
                                ->icon('bs.pencil')
                                ->route('platform.complex.edit', $complex),

                            Button::make('Удалить')
                                ->icon('bs.trash3')
                                ->confirm('Удалить комплекс?')
                                ->method('remove', [
                                    'complex' => $complex->id
                                ])
                        ])
                    ),
            ]),
        ];
    }

    public function remove(Complex $complex)
    {
        $complex->delete();
        Toast::info('Комплекс удалён.');
    }
}
