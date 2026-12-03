<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuoteGeneratorManufacturingParty extends Model
{
    protected $table = 'b0187_party';

    protected $fillable = ['account_name', 'contact_name', 'city_name', 'reference_code', 'money_amount', 'balance_due'];

    protected $casts = ['money_amount' => 'decimal:2', 'balance_due' => 'decimal:2'];
}
