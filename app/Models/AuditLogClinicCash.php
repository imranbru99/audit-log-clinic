<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLogClinicCash extends Model
{
    protected $table = 'b0326_cash';

    protected $fillable = ['currency_code', 'money_note', 'issued_on', 'net_amount', 'money_state', 'receipt_sent'];

    protected $casts = ['issued_on' => 'date', 'net_amount' => 'decimal:2', 'receipt_sent' => 'boolean'];
}
