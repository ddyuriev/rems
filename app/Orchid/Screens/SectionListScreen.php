<?php

declare(strict_types=1);

namespace App\Orchid\Screens;

use App\Models\Section;
use Illuminate\Support\Facades\Cache;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\DropDown;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Screen;
use Orchid\Screen\TD;
use Orchid\Support\Facades\Layout;
use Orchid\Support\Facades\Toast;

class SectionListScreen extends Screen
{
    public function query(): array
    {
        $filters = request()->all();
        $cacheKey = 'sections_list_' . md5(json_encode($filters));

        $sections = Cache::tags(['sections', 'sections_list_'])
            ->remember($cacheKey, 3600, function () {
                return Section::with('building')->filters()->paginate();
            });

        return ['sections' => $sections];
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

                TD::make('actions', 'Действия')
                    ->align(TD::ALIGN_CENTER)
                    ->render(fn (Section $section) =>
                    DropDown::make()
                        ->icon('bs.three-dots-vertical')
                        ->list([
                            Link::make('Редактировать')
                                ->icon('bs.pencil')
                                ->route('platform.section.edit', $section),

                            Button::make('Удалить')
                                ->icon('bs.trash3')
                                ->confirm('Удалить секцию?')
                                ->method('remove', [
                                    'section' => $section->id
                                ])
                        ])
                    ),

            ]),
        ];
    }

    public function remove(Section $section)
    {
        $section->delete();
        Toast::info('Секция удалена.');
    }
}
