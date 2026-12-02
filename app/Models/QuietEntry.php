<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuietEntry extends Model
{
    protected $table = 'quiet_entries';

    protected $fillable = ['for_date', 'matters', 'can_wait', 'reason'];

    protected $casts = ['for_date' => 'date'];
}
