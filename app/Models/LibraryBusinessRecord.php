<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LibraryBusinessRecord extends Model
{
    protected $table = 'b0840_record';

    protected $fillable = ['job_title', 'booked_for', 'qty_done', 'handler_name', 'window_start', 'source_name'];

    protected $casts = ['booked_for' => 'datetime', 'window_start' => 'datetime'];
}
