<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentPortalRecord extends Model
{
    protected $table = 'b0368_record';

    protected $fillable = ['student_code', 'course_name', 'enrolled_on', 'present_flag', 'opened_on', 'window_end'];

    protected $casts = ['enrolled_on' => 'date', 'present_flag' => 'boolean', 'opened_on' => 'date', 'window_end' => 'datetime'];
}
