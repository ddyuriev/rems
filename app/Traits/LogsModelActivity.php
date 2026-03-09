<?php

namespace App\Traits;

use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

trait LogsModelActivity
{
    use LogsActivity;

    public function getActivitylogOptions(): LogOptions
    {
//        return LogOptions::defaults()
//            ->logOnlyDirty()
//            ->logFillable()
//            ->dontSubmitEmptyLogs()
//            ->dontLogIfAttributesChangedOnly(['updated_at']);

        return LogOptions::defaults()
            ->useLogName(class_basename($this))
            ->logOnlyDirty()
            ->logFillable()
            ->dontSubmitEmptyLogs()
            ->dontLogIfAttributesChangedOnly(['updated_at']);
    }


}
