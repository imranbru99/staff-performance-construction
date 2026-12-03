<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StaffPerformanceConstructionParty extends Model
{
    protected $table = 'b0261_party';

    protected $fillable = ['account_name', 'contact_name', 'open_balance', 'since_on', 'condition_note', 'sequence_no'];

    protected $casts = ['open_balance' => 'decimal:2', 'since_on' => 'date'];
}
