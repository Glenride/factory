<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PageContact extends Model
{
    public $timestamps = false;

    protected $table = 'am_page_contacts';

    protected $fillable = ['page_id', 'name', 'email', 'message'];

    protected $casts = ['created_at' => 'datetime'];
}
