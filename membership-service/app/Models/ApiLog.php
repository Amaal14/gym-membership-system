<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// one request that the Membership service sent to another service
class ApiLog extends Model
{
    protected $primaryKey = 'log_id';

    protected $fillable = ['service', 'method', 'url', 'status', 'request_body', 'response_body', 'duration_ms'];
}
