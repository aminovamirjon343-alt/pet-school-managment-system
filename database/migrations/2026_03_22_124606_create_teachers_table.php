<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('teachers', function (Blueprint $table) {
            $table->id();
//            $table->string('user_id');
            $table->unsignedBigInteger('school_id');
            $table->string('first_name');
            $table->string('last_name');
            $table->unsignedBigInteger('subject_id');
            $table->string('phone')->nullable();
            $table->string('experience')->nullable();
            $table->timestamps();


           $table->foreign('school_id')->references('id')->on('schools')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('teachers');
    }
};
