<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuoteSalonDiary extends Model
{
    protected $table = 'b0710_diary';

    protected $fillable = ['attachment_ref', 'minutes_spent', 'next_step', 'happened_on', 'follow_up_on', 'severity'];

    protected $casts = ['happened_on' => 'date', 'follow_up_on' => 'date'];
}
