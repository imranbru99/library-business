<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LibraryBusinessCrew extends Model
{
    protected $table = 'b0840_crew';

    protected $fillable = ['language_name', 'hourly_rate', 'hired_on', 'hours_week', 'active_crew', 'crew_note'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'hired_on' => 'date', 'active_crew' => 'boolean'];
}
