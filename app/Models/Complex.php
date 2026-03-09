<?php

declare(strict_types=1);

namespace App\Models;

use App\Observers\ComplexObserver;
use App\Traits\LogsModelActivity;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Orchid\Attachment\Attachable;
use Orchid\Filters\Filterable;
use Orchid\Filters\Types\Like;
use Orchid\Filters\Types\Where;
use Orchid\Screen\AsSource;

#[ObservedBy(ComplexObserver::class)]
class Complex extends Model
{
    use LogsModelActivity, Attachable, AsSource, HasFactory, Filterable;

    protected $fillable = [
        'name',
        'description',
        'address',
        'status',
        'latitude',
        'longitude',
    ];

    protected $allowedFilters = [
        'id' => Where::class,
        'name' => Like::class,
        'address' => Like::class,
        'status' => Where::class,
    ];

    protected $allowedSorts = [
        'id',
        'name',
        'address',
        'status',
        'created_at',
    ];
}
