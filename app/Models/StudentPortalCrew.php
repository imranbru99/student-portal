<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentPortalCrew extends Model
{
    protected $table = 'b0368_crew';

    protected $fillable = ['skill_name', 'crew_note', 'hourly_rate', 'hired_on', 'hours_week', 'active_crew'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'hired_on' => 'date', 'active_crew' => 'boolean'];
}
