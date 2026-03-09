<?php

declare(strict_types=1);

namespace App\Models;

use App\Observers\SectionObserver;
use App\Traits\LogsModelActivity;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Orchid\Filters\Filterable;
use Orchid\Filters\Types\Like;
use Orchid\Filters\Types\Where;
use Orchid\Screen\AsSource;

#[ObservedBy(SectionObserver::class)]
class Section extends Model
{
    use LogsModelActivity, AsSource, HasFactory, Filterable;

    protected $fillable = [
        'building_id',
        'name',
        'floors_count',
    ];

    protected $allowedFilters = [
        'id' => Where::class,
        'building_id' => Where::class,
        'name' => Like::class,
        'floors_count' => Where::class,
    ];

    protected $allowedSorts = [
        'id',
        'building_id',
        'name',
        'floors_count',
    ];

    public function building(): BelongsTo
    {
        return $this->belongsTo(Building::class);
    }
}
