<?php

declare(strict_types=1);

namespace App\Orchid\Filters;

use Illuminate\Database\Eloquent\Builder;
use Orchid\Filters\Filter;
use Orchid\Screen\Field;
use Orchid\Screen\Fields\Input;

class SectionFilter extends Filter
{
    public function name(): string
    {
        return 'Секция';
    }

    public function parameters(): array
    {
        return ['section_name'];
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
        return $builder->whereHas('floor.section', function ($q) {

            $q->where('name', 'like', '%' . $this->request->get('section_name') . '%');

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
            Input::make('section_name')
                ->type('string')
                ->title('Секция')
                ->placeholder('секция')
                ->value($this->request->get('section_name'))
        ];

    }
}
