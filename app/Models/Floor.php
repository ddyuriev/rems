<?php

declare(strict_types=1);

namespace App\Models;

use App\Traits\LogsModelActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Orchid\Attachment\Attachable;
use Orchid\Filters\Filterable;
use Orchid\Filters\Types\Where;
use Orchid\Screen\AsSource;

class Floor extends Model
{
    use LogsModelActivity, Attachable, AsSource, HasFactory, Filterable;

    protected $fillable = [
        'section_id',
        'building_id',
        'number',
        'apartments_count',
    ];

    protected $allowedFilters = [
        'id' => Where::class,
        'section_id' => Where::class,
        'building_id' => Where::class,
        'number' => Where::class,
        'apartments_count' => Where::class,
    ];

    protected $allowedSorts = [
        'id',
        'section_id',
        'building_id',
        'number',
        'apartments_count',
    ];

    public function section(): BelongsTo
    {
        return $this->belongsTo(Section::class);
    }

    public function building(): BelongsTo
    {
        return $this->belongsTo(Building::class);
    }
}
