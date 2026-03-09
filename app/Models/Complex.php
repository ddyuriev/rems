<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Orchid\Filters\Filterable;
use Orchid\Screen\AsSource;
use Orchid\Filters\Types\Like;
use Orchid\Filters\Types\Where;
use Orchid\Attachment\Attachable;

class Complex extends Model
{
    use Attachable, AsSource, HasFactory, Filterable;

    protected $fillable = [
        'name',
        'description',
        'address',
        'status',
        'latitude',
        'longitude',
    ];

    protected $allowedFilters = [
        'id'      => Where::class,
        'name'    => Like::class,
        'address' => Like::class,
        'status'  => Where::class,
    ];

    protected $allowedSorts = [
        'id',
        'name',
        'address',
        'status',
        'created_at',
    ];
}
