<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DistributedWorker extends Model
{
    protected $connection = 'mysql';

    protected $table = 'distributed_workers';

    protected $fillable = [

        'worker_id',

        'hostname',

        'process_id',

        'queue_connection',

        'queue_name',

        'status',

        'current_job',

        'started_at',

        'last_heartbeat_at',

    ];

    protected $casts = [

        'process_id' => 'integer',

        'started_at' => 'datetime',

        'last_heartbeat_at' => 'datetime',

    ];

    /*
    |--------------------------------------------------------------------------
    | WORKER STATUS
    |--------------------------------------------------------------------------
    */

    public function getRuntimeStatusAttribute(): string
    {
        if (!$this->last_heartbeat_at) {

            return 'offline';
        }

        $age = now()->timestamp
            - $this->last_heartbeat_at->timestamp;

        $timeout = $this->status === 'processing'
            ? 330
            : 30;

        if ($age > $timeout) {

            return 'offline';
        }

        return $this->status === 'processing'
            ? 'processing'
            : 'online';
    }

    /*
    |--------------------------------------------------------------------------
    | HEARTBEAT AGE
    |--------------------------------------------------------------------------
    */

    public function getHeartbeatAgeAttribute(): ?int
    {
        if (!$this->last_heartbeat_at) {

            return null;
        }

        return max(
            0,
            now()->timestamp
                - $this->last_heartbeat_at->timestamp
        );
    }
}