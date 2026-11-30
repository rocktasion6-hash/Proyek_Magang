<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DistributedJobLog extends Model
{
    protected $connection = 'mysql';

    protected $table = 'distributed_job_logs';

    protected $fillable = [

        'job_uuid',
        'job_name',
        'queue_name',
        'worker_id',
        'hostname',
        'process_id',
        'status',
        'attempts',
        'payload',
        'result',
        'error_message',
        'queued_at',
        'started_at',
        'finished_at',
        'duration_seconds',

    ];

    protected $casts = [

        'payload' => 'array',

        'result' => 'array',

        'process_id' => 'integer',

        'attempts' => 'integer',

        'queued_at' => 'datetime',

        'started_at' => 'datetime',

        'finished_at' => 'datetime',

        'duration_seconds' => 'decimal:4',

    ];
}