<?php

declare(strict_types=1);

namespace App\Orchid\Filters;

use Illuminate\Database\Eloquent\Builder;
use Orchid\Filters\Filter;
use Orchid\Screen\Fields\Input;

class FloorNumberRangeFilter extends Filter
{
    public function name(): string
    {
        return 'Диапазон этажей';
    }

    public function parameters(): array
    {
        return ['floor_number_from', 'floor_number_to'];
    }

    public function run(Builder $builder): Builder
    {
        if ($this->request->filled('floor_number_from')) {
            $builder->where('floors.number', '>=', $this->request->floor_number_from);
        }
        if ($this->request->filled('floor_number_to')) {
            $builder->where('floors.number', '<=', $this->request->floor_number_to);
        }

        return $builder;
    }

    public function display(): array
    {
        return [
            Input::make('floor_number_from')
                ->type('number')
                ->title('Этаж от')
                ->placeholder('этаж от')
                ->value($this->request->get('floor_number_from')),

            Input::make('floor_number_to')
                ->type('number')
                ->title('Этаж до')
                ->placeholder('этаж до')
                ->value($this->request->get('floor_number_to')),
        ];
    }
}
