<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('consultations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users'); // pasien
            $table->foreignId('nakes_id')->constrained('users'); // dokter
            $table->text('keluhan');
            $table->text('diagnosa')->nullable();
            $table->text('resep')->nullable();
            $table->enum('status', ['Waiting', 'Finished'])->default('Waiting');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('consultations');
    }
};
