<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LibraryBusinessCash extends Model
{
    protected $table = 'b0840_cash';

    protected $fillable = ['reference_code', 'chase_on', 'receipt_sent', 'due_on', 'net_amount', 'method_name'];

    protected $casts = ['chase_on' => 'date', 'receipt_sent' => 'boolean', 'due_on' => 'date', 'net_amount' => 'decimal:2'];
}
