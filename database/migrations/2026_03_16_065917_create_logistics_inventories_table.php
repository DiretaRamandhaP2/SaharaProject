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
        Schema::create('logistics_inventories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('faskes_id')->constrained('faskes');
            $table->enum('item_type', ['Blood', 'Medicine', 'Vaccine']);
            $table->string('item_name');
            $table->integer('stock_quantity');
            $table->timestamp('last_update')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('logistics_inventories');
    }
};
