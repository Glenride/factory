<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmailCapture extends Model
{
    protected $table = 'am_email_captures';

    protected $fillable = ['email', 'source'];
}
