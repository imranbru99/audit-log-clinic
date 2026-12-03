<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLogClinicDiary extends Model
{
    protected $table = 'b0326_diary';

    protected $fillable = ['witness_name', 'next_step', 'diary_note', 'happened_at', 'entry_body', 'severity'];

    protected $casts = ['happened_at' => 'datetime'];
}
