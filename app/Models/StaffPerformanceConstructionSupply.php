<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StaffPerformanceConstructionSupply extends Model
{
    protected $table = 'b0261_supply';

    protected $fillable = ['item_name', 'preferred', 'quality_ok', 'warehouse_name', 'supply_note', 'tax_number'];

    protected $casts = ['preferred' => 'boolean', 'quality_ok' => 'boolean'];
}
