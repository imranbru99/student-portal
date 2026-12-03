<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentPortalSupply extends Model
{
    protected $table = 'b0368_supply';

    protected $fillable = ['contact_name', 'min_order', 'contract_until', 'warehouse_name', 'pack_qty', 'lead_days'];

    protected $casts = ['contract_until' => 'date'];
}
