<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StaffPerformanceConstructionDiary extends Model
{
    protected $table = 'b0261_diary';

    protected $fillable = ['owner_name', 'location_name', 'closed_flag', 'attachment_ref', 'diary_note', 'happened_at'];

    protected $casts = ['closed_flag' => 'boolean', 'happened_at' => 'datetime'];
}
