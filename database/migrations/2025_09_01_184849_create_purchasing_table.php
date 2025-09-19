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
        Schema::create('purchasing', function (Blueprint $table) {
            $table->id();
            $table->foreignId('purchase_order_id')->constrained('purchase_orders')->onDelete('cascade');
            $table->unsignedBigInteger('category');
            $table->unsignedBigInteger('sub_cat');
            $table->unsignedBigInteger('item_name');
            $table->string('measurement')->nullable();
            $table->decimal('rate_per_pcs', 10, 2)->nullable();
            $table->integer('available_pcs')->nullable();
            $table->integer('ordered_pcs')->required();
            $table->decimal('amount', 12, 2)->nullable();
            $table->timestamps();
        });
        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('purchasing');
    }
};
