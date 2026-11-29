<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Bruise extends Model
{
    protected $table = 'app_08_bruises';

    protected $fillable = [
        'user_id',
        'input_text',
        'job_context',
        'matched_rule_id',
    ];

    public function rule(): BelongsTo
    {
        return $this->belongsTo(Rule::class, 'matched_rule_id');
    }

    public function paths(): HasMany
    {
        return $this->hasMany(Path::class, 'bruise_id');
    }

    public function experiments(): HasMany
    {
        return $this->hasMany(Experiment::class, 'bruise_id');
    }

    public function sprints(): HasMany
    {
        return $this->hasMany(Sprint::class, 'bruise_id');
    }
}
