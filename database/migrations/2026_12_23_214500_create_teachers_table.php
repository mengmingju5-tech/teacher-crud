<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tbl_teacher', function (Blueprint $table): void {
            $table->increments('id');
            $table->string('full_name', 128);
            $table->string('gender', 10);
            $table->string('tel', 20);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_teacher');
    }
};
