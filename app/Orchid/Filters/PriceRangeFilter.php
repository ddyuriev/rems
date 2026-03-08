<?php

declare(strict_types=1);

namespace App\Orchid\Filters;

use Illuminate\Database\Eloquent\Builder;
use Orchid\Filters\Filter;
use Orchid\Screen\Fields\Input;

class PriceRangeFilter extends Filter
{
    public function name(): string
    {
        return 'Диапазон цен';
    }

    public function parameters(): array
    {
        return ['price_from', 'price_to'];
    }

    public function run(Builder $builder): Builder
    {
        if ($this->request->filled('price_from')) {
            $builder->where('base_price', '>=', $this->request->price_from);
        }
        if ($this->request->filled('price_to')) {
            $builder->where('base_price', '<=', $this->request->price_to);
        }

        return $builder;
    }

    public function display(): array
    {
        return [
            Input::make('price_from')
                ->type('number')
                ->title('Цена от')
                ->placeholder('цена от')
                ->value($this->request->get('price_from')),

            Input::make('price_to')
                ->type('number')
                ->title('Цена до')
                ->placeholder('цена до')
                ->value($this->request->get('price_to')),
        ];
    }
}
