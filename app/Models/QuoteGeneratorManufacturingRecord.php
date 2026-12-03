<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuoteGeneratorManufacturingRecord extends Model
{
    protected $table = 'b0187_record';

    protected $fillable = ['quote_no', 'prospect_name', 'valid_until', 'qty_good', 'qty_scrap', 'due_on'];

    protected $casts = ['valid_until' => 'date', 'due_on' => 'date'];
}
