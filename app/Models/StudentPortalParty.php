<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentPortalParty extends Model
{
    protected $table = 'b0368_party';

    protected $fillable = ['learner_name', 'guardian_name', 'attendance_pct', 'active_student', 'learner_note', 'location_name'];

    protected $casts = ['active_student' => 'boolean'];
}
