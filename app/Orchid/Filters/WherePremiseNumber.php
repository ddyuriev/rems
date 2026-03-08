<?php

declare(strict_types=1);

namespace App\Orchid\Filters;

use Orchid\Filters\Types\Where;
use Illuminate\Database\Eloquent\Builder;


class WherePremiseNumber extends Where
{

    public function run(Builder $builder): Builder
    {
        if ($value = $this->request->input('filter.number')) {
            $builder->where('premises.number', $value);
        }

        return $builder;
    }
}
