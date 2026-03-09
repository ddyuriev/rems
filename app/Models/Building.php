<?php

declare(strict_types=1);

namespace App\Models;

use App\Observers\BuildingObserver;
use App\Traits\LogsModelActivity;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Orchid\Filters\Filterable;
use Orchid\Filters\Types\Like;
use Orchid\Filters\Types\Where;
use Orchid\Screen\AsSource;

#[ObservedBy(BuildingObserver::class)]
class Building extends Model
{
    use LogsModelActivity, AsSource, HasFactory, Filterable;

    protected $fillable = [
        'complex_id',
        'name',
        'floors_count',
        'build_year',
    ];

    protected $allowedFilters = [
        'id' => Where::class,
        'complex_id' => Where::class,
        'name' => Like::class,
        'floors_count' => Where::class,
        'build_year' => Where::class,
    ];

    protected $allowedSorts = [
        'id',
        'complex_id',
        'name',
        'floors_count',
        'build_year',
    ];

    public function complex(): BelongsTo
    {
        return $this->belongsTo(Complex::class);
    }
}
