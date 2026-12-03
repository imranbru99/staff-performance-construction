<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StaffPerformanceConstructionCash extends Model
{
    protected $table = 'b0261_cash';

    protected $fillable = ['payer_name', 'tax_amount', 'method_name', 'late_fee', 'approved_flag', 'money_note'];

    protected $casts = ['tax_amount' => 'decimal:2', 'late_fee' => 'decimal:2', 'approved_flag' => 'boolean'];
}
