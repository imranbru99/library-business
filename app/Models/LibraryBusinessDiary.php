<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LibraryBusinessDiary extends Model
{
    protected $table = 'b0840_diary';

    protected $fillable = ['owner_name', 'closed_flag', 'severity', 'attachment_ref', 'public_flag', 'next_step'];

    protected $casts = ['closed_flag' => 'boolean', 'public_flag' => 'boolean'];
}
