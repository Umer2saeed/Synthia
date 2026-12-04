<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PostViewLog extends Model
{
    public $timestamps = false;

    protected $fillable = ['post_id', 'source', 'referrer_host', 'viewed_at'];

    protected $casts = ['viewed_at' => 'datetime'];
}
