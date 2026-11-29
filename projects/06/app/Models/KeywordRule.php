<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KeywordRule extends Model
{
    protected $table = 'day2_keyword_rules';

    public $timestamps = false;

    protected $fillable = ['type', 'keyword'];

    public const TYPES = ['bug', 'improvement', 'experiment', 'unclassified'];
}
