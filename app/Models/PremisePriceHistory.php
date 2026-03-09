<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Orchid\Filters\Filterable;
use Orchid\Screen\AsSource;

class PremisePriceHistory extends Model
{
    use  AsSource, Filterable;

    protected $fillable = [
        'premise_id',
        'old_base_price',
        'new_base_price',
        'user_id',
    ];

    public function premise()
    {
        return $this->belongsTo(Premise::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
