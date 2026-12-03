<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentPortalCash extends Model
{
    protected $table = 'b0368_cash';

    protected $fillable = ['reference_code', 'money_note', 'due_on', 'net_amount', 'method_name', 'money_state'];

    protected $casts = ['due_on' => 'date', 'net_amount' => 'decimal:2'];
}
