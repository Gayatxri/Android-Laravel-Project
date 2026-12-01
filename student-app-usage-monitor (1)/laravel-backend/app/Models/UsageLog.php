<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UsageLog extends Model
{
    protected $table = 'usage_logs';

    protected $fillable = [
        'register_number',
        'package_name',
        'logged_at',
        'timestamp_ms',
    ];

    protected $casts = [
        'logged_at' => 'datetime',
        'timestamp_ms' => 'integer',
    ];
}
