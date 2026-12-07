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
        Schema::create('transfers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('out_store_id')->constrained('stores');
            $table->foreignId('in_store_id')->constrained('stores');
            $table->foreignId('product_id')->constrained();
            $table->date('transfer_date');
            $table->unsignedInteger('quantity');
            $table->timestamps();

            $table->unique(['in_store_id','out_store_id', 'product_id', 'transfer_date'], 'transfer_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transfers');
    }
};
