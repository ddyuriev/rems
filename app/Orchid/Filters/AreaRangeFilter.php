<?php

declare(strict_types=1);

namespace App\Orchid\Filters;

use Illuminate\Database\Eloquent\Builder;
use Orchid\Filters\Filter;
use Orchid\Screen\Fields\Input;

class AreaRangeFilter extends Filter
{
    public function name(): string
    {
        return 'Диапазон площади';
    }

    public function parameters(): array
    {
        return ['area_from', 'area_to'];
    }

    public function run(Builder $builder): Builder
    {
        if ($this->request->filled('area_from')) {
            $builder->where('total_area', '>=', $this->request->area_from);
        }
        if ($this->request->filled('area_to')) {
            $builder->where('total_area', '<=', $this->request->area_to);
        }

        return $builder;
    }

    public function display(): array
    {
        return [
            Input::make('area_from')
                ->type('number')
                ->title('Площадь от')
                ->placeholder('площадь от')
                ->value($this->request->get('area_from')),

            Input::make('area_to')
                ->type('number')
                ->title('Площадь до')
                ->placeholder('площадь до')
                ->value($this->request->get('area_to')),
        ];
    }
}
