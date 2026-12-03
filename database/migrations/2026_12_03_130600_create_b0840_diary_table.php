<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0840_diary', function (Blueprint $table) {
            $table->id();
            $table->string('owner_name');
            $table->boolean('closed_flag')->default(false);
            $table->string('severity');
            $table->string('attachment_ref');
            $table->boolean('public_flag')->default(false);
            $table->string('next_step');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0840_diary');
    }
};
