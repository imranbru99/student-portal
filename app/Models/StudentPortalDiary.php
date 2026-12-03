<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentPortalDiary extends Model
{
    protected $table = 'b0368_diary';

    protected $fillable = ['owner_name', 'closed_flag', 'severity', 'witness_name', 'minutes_spent', 'public_flag'];

    protected $casts = ['closed_flag' => 'boolean', 'public_flag' => 'boolean'];
}
