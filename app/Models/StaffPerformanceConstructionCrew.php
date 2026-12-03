<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StaffPerformanceConstructionCrew extends Model
{
    protected $table = 'b0261_crew';

    protected $fillable = ['role_title', 'hours_week', 'station_name', 'skill_name', 'review_on', 'language_name'];

    protected $casts = ['review_on' => 'date'];
}
