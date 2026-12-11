<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RequestLog extends Model
{
    protected $primaryKey = 'log_id';

    protected $fillable = ['ip', 'method', 'path', 'status'];
}
