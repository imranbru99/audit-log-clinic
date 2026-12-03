<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLogClinicCrew extends Model
{
    protected $table = 'b0326_crew';

    protected $fillable = ['station_name', 'skill_name', 'emergency_name', 'shift_name', 'hired_on', 'active_crew'];

    protected $casts = ['hired_on' => 'date', 'active_crew' => 'boolean'];
}
