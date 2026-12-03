<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuoteGeneratorManufacturingSupply extends Model
{
    protected $table = 'b0187_supply';

    protected $fillable = ['item_name', 'sku_code', 'min_order', 'contract_until', 'quality_ok', 'currency_code'];

    protected $casts = ['contract_until' => 'date', 'quality_ok' => 'boolean'];
}
