<?php

namespace App\Observers;

use App\Models\Section;
use Illuminate\Support\Facades\Cache;

class SectionObserver
{
    /**
     * Handle the Section "created" event.
     */
    public function created(Section $section): void
    {
        //
    }

    /**
     * Handle the Section "updated" event.
     */
    public function updated(Section $section): void
    {
        //
    }

    /**
     * Handle the Section "deleted" event.
     */
    public function deleted(Section $section): void
    {
        Cache::tags(['sections', 'dashboard'])->flush();
    }

    /**
     * Handle the Section "restored" event.
     */
    public function restored(Section $section): void
    {
        //
    }

    /**
     * Handle the Section "force deleted" event.
     */
    public function forceDeleted(Section $section): void
    {
        //
    }

    public function saved(Section $section): void
    {
        Cache::tags(['sections', 'dashboard'])->flush();
    }
}
