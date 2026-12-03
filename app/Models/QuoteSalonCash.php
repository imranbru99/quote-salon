<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuoteSalonCash extends Model
{
    protected $table = 'b0710_cash';

    protected $fillable = ['payer_name', 'net_amount', 'tax_amount', 'reference_code', 'currency_code', 'late_fee'];

    protected $casts = ['net_amount' => 'decimal:2', 'tax_amount' => 'decimal:2', 'late_fee' => 'decimal:2'];
}
