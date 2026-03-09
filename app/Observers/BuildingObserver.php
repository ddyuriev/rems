<?php

declare(strict_types=1);

namespace App\Observers;

use App\Models\Building;
use Illuminate\Support\Facades\Cache;

class BuildingObserver
{
    /**
     * Handle the Building "created" event.
     */
    public function created(Building $building): void
    {
        //
    }

    /**
     * Handle the Building "updated" event.
     */
    public function updated(Building $building): void
    {
        //
    }

    /**
     * Handle the Building "deleted" event.
     */
    public function deleted(Building $building): void
    {
        Cache::tags(['buildings', 'sections', 'dashboard'])->flush();
    }

    /**
     * Handle the Building "restored" event.
     */
    public function restored(Building $building): void
    {
        //
    }

    /**
     * Handle the Building "force deleted" event.
     */
    public function forceDeleted(Building $building): void
    {
        //
    }

    public function saved(Building $building): void
    {
        Cache::tags(['buildings', 'sections', 'dashboard'])->flush();
    }


}
