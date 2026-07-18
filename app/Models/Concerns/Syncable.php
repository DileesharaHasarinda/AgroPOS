<?php

namespace App\Models\Concerns;

use Illuminate\Support\Str;

trait Syncable
{
    protected static function bootSyncable(): void
    {
        static::creating(function ($model) {
            if (empty($model->uuid)) {
                $model->uuid = (string) Str::uuid();
            }

            if (empty($model->device_id)) {
                $model->device_id = config('app.device_id', env('DEVICE_ID', 'LOCAL-PC-01'));
            }

            if (empty($model->sync_status)) {
                $model->sync_status = 'pending';
            }

            $model->last_modified_at = now();
        });

        static::updating(function ($model) {
            $model->sync_status = 'pending';
            $model->last_modified_at = now();
        });
    }

    public function markSynced(): void
    {
        $this->sync_status = 'synced';
        $this->synced_at = now();
        $this->saveQuietly();
    }
}
