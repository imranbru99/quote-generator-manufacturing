<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuoteGeneratorManufacturingDiary extends Model
{
    protected $table = 'b0187_diary';

    protected $fillable = ['owner_name', 'location_name', 'entry_body', 'minutes_spent', 'cost_impact', 'happened_on'];

    protected $casts = ['cost_impact' => 'decimal:2', 'happened_on' => 'date'];
}
