<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuoteGeneratorManufacturingCrew extends Model
{
    protected $table = 'b0187_crew';

    protected $fillable = ['role_title', 'shift_name', 'hours_week', 'station_name', 'crew_note', 'language_name'];

    protected $casts = [];
}
