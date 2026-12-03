<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LibraryBusinessParty extends Model
{
    protected $table = 'b0840_party';

    protected $fillable = ['account_name', 'contact_name', 'quantity_count', 'window_end', 'condition_note', 'source_name'];

    protected $casts = ['window_end' => 'datetime'];
}
