<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PageTweak extends Model
{
    public $timestamps = false;

    protected $table = 'am_page_tweaks';

    protected $fillable = ['page_id', 'body'];

    protected $casts = ['created_at' => 'datetime'];
}
