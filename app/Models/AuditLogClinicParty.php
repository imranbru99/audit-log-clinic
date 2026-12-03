<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLogClinicParty extends Model
{
    protected $table = 'b0326_party';

    protected $fillable = ['patient_name', 'chart_no', 'visit_count', 'next_visit', 'owner_name', 'window_start'];

    protected $casts = ['next_visit' => 'date', 'window_start' => 'datetime'];
}
