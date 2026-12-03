<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuoteSalonParty extends Model
{
    protected $table = 'b0710_party';

    protected $fillable = ['account_name', 'contact_name', 'opened_on', 'channel_name', 'tax_amount', 'sequence_no'];

    protected $casts = ['opened_on' => 'date', 'tax_amount' => 'decimal:2'];
}
