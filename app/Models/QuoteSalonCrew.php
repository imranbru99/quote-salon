<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuoteSalonCrew extends Model
{
    protected $table = 'b0710_crew';

    protected $fillable = ['role_title', 'phone_no', 'active_crew', 'skill_name', 'review_on', 'overtime_ok'];

    protected $casts = ['active_crew' => 'boolean', 'review_on' => 'date', 'overtime_ok' => 'boolean'];
}
