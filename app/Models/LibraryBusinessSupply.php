<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LibraryBusinessSupply extends Model
{
    protected $table = 'b0840_supply';

    protected $fillable = ['contact_name', 'contract_until', 'quality_ok', 'tax_number', 'pack_qty', 'lead_days'];

    protected $casts = ['contract_until' => 'date', 'quality_ok' => 'boolean'];
}
