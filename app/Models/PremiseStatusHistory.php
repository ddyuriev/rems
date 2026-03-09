<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PremiseStatusHistory extends Model
{
    protected $fillable = [
        'premise_id',
        'old_status',
        'new_status',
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
