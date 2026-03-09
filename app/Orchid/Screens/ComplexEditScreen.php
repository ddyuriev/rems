<?php

declare(strict_types=1);

namespace App\Orchid\Screens;

use App\Models\Complex;
use Illuminate\Http\Request;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Fields\TextArea;
use Orchid\Screen\Screen;
use Orchid\Support\Color;
use Orchid\Support\Facades\Layout;
use Orchid\Support\Facades\Toast;
use Orchid\Screen\Fields\Upload;

class ComplexEditScreen extends Screen
{
    public ?Complex $complex = null;

    public function query(Complex $complex): iterable
    {
        return [
            'complex' => $complex->load('attachment'),
        ];
    }

    public function name(): ?string
    {
        return $this->complex->exists
            ? 'Редактирование комплекса'
            : 'Создание комплекса';
    }

    public function commandBar(): iterable
    {
        return [
            Button::make('Удалить')
                ->icon('bs.trash3')
                ->confirm('Вы уверены, что хотите удалить этот комплекс?')
                ->method('remove')
                ->canSee($this->complex->exists),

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
                Input::make('complex.name')
                    ->title('Название')
                    ->placeholder('Название жилого комплекса')
                    ->required(),

                TextArea::make('complex.description')
                    ->title('Описание')
                    ->rows(5)
                    ->placeholder('Краткое описание комплекса'),

                Input::make('complex.address')
                    ->title('Адрес')
                    ->placeholder('Город, улица, дом')
                    ->required(),

                Select::make('complex.status')
                    ->title('Статус')
                    ->options([
                        'planning' => 'Планируется',
                        'construction' => 'Строится',
                        'completed' => 'Сдан',
                    ])
                    ->required(),

                Input::make('complex.latitude')
                    ->title('Широта')
                    ->type('number')
                    ->step('0.000001'),

                Input::make('complex.longitude')
                    ->title('Долгота')
                    ->type('number')
                    ->step('0.000001'),

                Upload::make('complex.attachment')
                    ->title('Изображения комплекса')
                    ->groups('complexes')
                    ->multiple()
                    ->maxFiles(10)
                    ->path('complexes'),
            ]),
        ];
    }

    public function save(Complex $complex, Request $request)
    {
        $validated = $request->validate([
            'complex.name' => ['required', 'string', 'max:255'],
            'complex.description' => ['nullable', 'string'],
            'complex.address' => ['required', 'string', 'max:255'],
            'complex.status' => ['required', 'in:planning,construction,completed'],
            'complex.latitude' => ['nullable', 'numeric'],
            'complex.longitude' => ['nullable', 'numeric'],
        ]);

        $complex->fill($validated['complex'])->save();

        $complex->attachments()->sync(
            $request->input('complex.attachment', [])
        );

        Toast::info('Комплекс сохранён.');

        return redirect()->route('platform.complex.list');
    }

    public function remove(Complex $complex)
    {
        $complex->delete();

        Toast::info('Комплекс удалён.');

        return redirect()->route('platform.complex.list');
    }
}
