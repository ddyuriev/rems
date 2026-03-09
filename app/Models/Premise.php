<?php

declare(strict_types=1);

namespace App\Models;

use App\Orchid\Filters\AreaRangeFilter;
use App\Orchid\Filters\BuildingFilter;
use App\Orchid\Filters\ComplexFilter;
use App\Orchid\Filters\DiscountPriceRangeFilter;
use App\Orchid\Filters\FloorNumberRangeFilter;
use App\Orchid\Filters\SectionFilter;
use App\Orchid\Filters\WherePremiseNumber;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Orchid\Filters\Filterable;
use Orchid\Filters\Types\Where;
use Orchid\Screen\AsSource;
use App\Orchid\Filters\PriceRangeFilter;
use Orchid\Attachment\Attachable;
use App\Traits\LogsModelActivity;
use App\Observers\PremiseObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use App\Orchid\Filters\WherePremiseStatus;
use Orchid\Metrics\Chartable;

#[ObservedBy(PremiseObserver::class)]
class Premise extends Model
{
    use Chartable, LogsModelActivity, Attachable, AsSource, HasFactory, Filterable;

    protected $fillable = [
        'floor_id',
        'number',
        'type',
        'rooms_count',
        'total_area',
        'living_area',
        'kitchen_area',
        'status',
        'base_price',
        'discounted_price',
        'price_per_meter',
        'features',
    ];

    protected $casts = [
        'features' => 'array',
    ];

    protected $allowedFilters = [
        'id' => Where::class,
        'type' => Where::class,
        'rooms_count' => Where::class,
        'total_area' => Where::class,
        'status' => WherePremiseStatus::class,
        'base_price' => Where::class,
        'discounted_price' => Where::class,
        AreaRangeFilter::class,
        PriceRangeFilter::class,
        DiscountPriceRangeFilter::class,
        FloorNumberRangeFilter::class,
        'number'=> WherePremiseNumber::class,
        ComplexFilter::class,
        BuildingFilter::class,
        SectionFilter::class
    ];

    protected $allowedSorts = [
        'id',
        'rooms_count',
        'total_area',
        'base_price',
        'discounted_price',
    ];

    public function floor(): BelongsTo
    {
        return $this->belongsTo(Floor::class);
    }

    protected function asJson($value, $flags = 0)
    {
        return json_encode($value, $flags | JSON_UNESCAPED_UNICODE);
    }

    public function statusHistory()
    {
        return $this->hasMany(PremiseStatusHistory::class);
    }
}
