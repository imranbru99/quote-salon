<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuoteSalonRecord extends Model
{
    protected $table = 'b0710_record';

    protected $fillable = ['service_name', 'stylist_name', 'service_price', 'product_used', 'margin_pct', 'handler_name'];

    protected $casts = ['service_price' => 'decimal:2', 'product_used' => 'boolean'];
}
