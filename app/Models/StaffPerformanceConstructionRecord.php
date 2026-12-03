<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StaffPerformanceConstructionRecord extends Model
{
    protected $table = 'b0261_record';

    protected $fillable = ['job_code', 'site_name', 'cost_to_date', 'report_on', 'due_on', 'channel_name'];

    protected $casts = ['cost_to_date' => 'decimal:2', 'report_on' => 'date', 'due_on' => 'date'];
}
