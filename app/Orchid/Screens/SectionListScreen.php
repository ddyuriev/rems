<?php

declare(strict_types=1);

namespace App\Orchid\Screens;

use App\Models\Section;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Screen;
use Orchid\Screen\TD;
use Orchid\Screen\Fields\Input;
use Orchid\Support\Facades\Layout;

class SectionListScreen extends Screen
{
    public function query(): array
    {
        return [
            'sections' => Section::with('building')
                ->filters()
                ->defaultSort('id')
                ->paginate(),
        ];
    }

    public function name(): string
    {
        return 'Секции';
    }

    public function commandBar(): array
    {
        return [
            Link::make('Создать')
                ->icon('plus')
                ->route('platform.section.create'),
        ];
    }

    public function layout(): array
    {
        return [
            Layout::table('sections', [
                TD::make('id', 'ID')
                    ->sort()
                    ->render(fn(Section $section) => Link::make((string)$section->id)
                        ->route('platform.section.edit', $section)
                    ),

                TD::make('building.name', 'Здание(корпус)'),

                TD::make('name', 'Название')
                    ->sort()
                    ->filter(Input::make())
                    ->render(fn (Section $section) =>
                    Link::make($section->name)
                        ->route('platform.section.edit', $section)
                    ),

                TD::make('floors_count', 'Количество этажей')
                    ->sort()
                    ->filter(Input::make()),

            ]),
        ];
    }
}
