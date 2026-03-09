<?php

declare(strict_types=1);

namespace App\Orchid\Filters;

use Orchid\Filters\Types\Where;
use Illuminate\Database\Eloquent\Builder;


class WherePremiseStatus extends Where
{
    public function run(Builder $builder): Builder
    {
        if ($value = $this->request->input('filter.status')) {
            $builder->where('premises.status', $value);
        }

        return $builder;
    }
}
