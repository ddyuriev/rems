<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Building extends Model
{
    use HasFactory;

    protected $fillable = [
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
