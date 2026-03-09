<?php

declare(strict_types=1);

namespace App\Observers;

use App\Models\Premise;
use App\Models\PremisePriceHistory;
use App\Models\PremiseStatusHistory;

class PremiseObserver
{
    /**
     * Handle the Premise "created" event.
     */
    public function created(Premise $premise): void
    {
        //
    }

    /**
     * Handle the Premise "updated" event.
     */
    public function updated(Premise $premise): void
    {
        //
    }

    /**
     * Handle the Premise "deleted" event.
     */
    public function deleted(Premise $premise): void
    {
        //
    }

    /**
     * Handle the Premise "restored" event.
     */
    public function restored(Premise $premise): void
    {
        //
    }

    /**
     * Handle the Premise "force deleted" event.
     */
    public function forceDeleted(Premise $premise): void
    {
        //
    }

    public function updating(Premise $premise)
    {
        if ($premise->isDirty('status')) {

            PremiseStatusHistory::create([
                'premise_id' => $premise->id,
                'old_status' => $premise->getOriginal('status'),
                'new_status' => $premise->status,
                'user_id' => auth()->id(),
            ]);

        }
        if ($premise->isDirty('base_price')) {

            PremisePriceHistory::create([
                'premise_id' => $premise->id,
                'old_base_price' => $premise->getOriginal('base_price'),
                'new_base_price' => $premise->base_price,
                'user_id' => auth()->id(),
            ]);

        }
    }
}
