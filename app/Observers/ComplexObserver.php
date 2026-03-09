<?php

declare(strict_types=1);

namespace App\Observers;

use App\Models\Complex;
use Illuminate\Support\Facades\Cache;

class ComplexObserver
{
    /**
     * Handle the Complex "created" event.
     */
    public function created(Complex $complex): void
    {
        //
    }

    /**
     * Handle the Complex "updated" event.
     */
    public function updated(Complex $complex): void
    {
        //
    }

    /**
     * Handle the Complex "deleted" event.
     */
    public function deleted(Complex $complex): void
    {
        Cache::tags(['buildings', 'complexes', 'sections', 'dashboard'])->flush();
    }

    /**
     * Handle the Complex "restored" event.
     */
    public function restored(Complex $complex): void
    {
        //
    }

    /**
     * Handle the Complex "force deleted" event.
     */
    public function forceDeleted(Complex $complex): void
    {
        //
    }

    public function saved(Complex $complex): void
    {
        Cache::tags(['buildings', 'complexes', 'sections', 'dashboard'])->flush();
    }


}
