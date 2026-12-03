<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLogClinicSupply extends Model
{
    protected $table = 'b0326_supply';

    protected $fillable = ['sku_code', 'next_delivery', 'preferred', 'contact_name', 'contract_until', 'tax_number'];

    protected $casts = ['next_delivery' => 'date', 'preferred' => 'boolean', 'contract_until' => 'date'];
}
