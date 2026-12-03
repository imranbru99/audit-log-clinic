<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLogClinicRecord extends Model
{
    protected $table = 'b0326_record';

    protected $fillable = ['chart_no', 'clinician_name', 'fee_amount', 'due_on', 'external_ref', 'condition_note'];

    protected $casts = ['fee_amount' => 'decimal:2', 'due_on' => 'date'];
}
