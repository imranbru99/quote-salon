<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuoteSalonSupply extends Model
{
    protected $table = 'b0710_supply';

    protected $fillable = ['item_name', 'lead_days', 'next_delivery', 'preferred', 'supply_note', 'currency_code'];

    protected $casts = ['next_delivery' => 'date', 'preferred' => 'boolean'];
}
