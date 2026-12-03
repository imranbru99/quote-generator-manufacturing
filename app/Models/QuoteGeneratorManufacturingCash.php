<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuoteGeneratorManufacturingCash extends Model
{
    protected $table = 'b0187_cash';

    protected $fillable = ['payer_name', 'issued_on', 'tax_amount', 'method_name', 'money_state', 'reference_code'];

    protected $casts = ['issued_on' => 'date', 'tax_amount' => 'decimal:2'];
}
