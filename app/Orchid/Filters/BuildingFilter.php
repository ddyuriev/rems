<?php

declare(strict_types=1);

namespace App\Orchid\Filters;

use Illuminate\Database\Eloquent\Builder;
use Orchid\Filters\Filter;
use Orchid\Screen\Field;
use Orchid\Screen\Fields\Input;

class BuildingFilter extends Filter
{
    public function name(): string
    {
        return 'Здание';
    }

    public function parameters(): array
    {
        return ['building_name'];
    }

    /**
     * Apply to a given Eloquent query builder.
     *
     * @param Builder $builder
     *
     * @return Builder
     */
    public function run(Builder $builder): Builder
    {
        $name = $this->request->get('building_name');

        return $builder->whereHas('floor', function ($query) use ($name) {
            $query->where(function ($q) use ($name) {
                $q->whereHas('building', function ($prev) use ($name) {
                    $prev->where('name', 'like', "%$name%");
                })
                    ->orWhereHas('section.building', function ($prev) use ($name) {
                        $prev->where('name', 'like', "%$name%");
                    });
            });
        });
    }

    /**
     * Get the display fields.
     *
     * @return Field[]
     */
    public function display(): iterable
    {
        return [
            Input::make('building_name')
                ->type('string')
                ->title('Здание')
                ->placeholder('здание')
                ->value($this->request->get('building_name'))
        ];

    }
}
