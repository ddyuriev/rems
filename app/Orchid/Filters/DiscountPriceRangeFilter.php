<?php

declare(strict_types=1);

namespace App\Orchid\Filters;

use Illuminate\Database\Eloquent\Builder;
use Orchid\Filters\Filter;
use Orchid\Screen\Fields\Input;

class DiscountPriceRangeFilter extends Filter
{
    public function name(): string
    {
        return 'Диапазон цен со скидкой';
    }

    public function parameters(): array
    {
        return ['discounted_price_from', 'discounted_price_to'];
    }

    public function run(Builder $builder): Builder
    {
        if ($this->request->filled('discounted_price_from')) {
            $builder->where('discounted_price', '>=', $this->request->discounted_price_from);
        }
        if ($this->request->filled('discounted_price_to')) {
            $builder->where('discounted_price', '<=', $this->request->discounted_price_to);
        }

        return $builder;
    }

    public function display(): array
    {
        return [
            Input::make('discounted_price_from')
                ->type('number')
                ->title('Цена со скидкой от')
                ->placeholder('цена со скидкой от')
                ->value($this->request->get('discounted_price_from')),

            Input::make('discounted_price_to')
                ->type('number')
                ->title('Цена со скидкой до')
                ->placeholder('Цена со скидкой до')
                ->value($this->request->get('discounted_price_to')),
        ];
    }
}
