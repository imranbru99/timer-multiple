<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NamedTimer extends Model
{
    protected $table = 'named_timers';

    protected $fillable = ['name', 'minutes', 'purpose', 'repeats'];

    protected $casts = ['repeats' => 'boolean'];
}
