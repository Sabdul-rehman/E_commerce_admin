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
        Schema::create('invoice_items', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_no')->unique(); 
            $table->string('warehouse')->nullable();   // WH dropdown
            $table->string('item_id');                 // Item ID dropdown
            $table->string('item_name');               // Item Name dropdown
            $table->string('price_level')->nullable(); // Price Level dropdown
            
            $table->decimal('sales_price', 12, 2)->default(0);
            $table->integer('sales_qty')->default(0);
            $table->decimal('retail_price', 12, 2)->default(0);
            $table->decimal('discount_percent', 5, 2)->default(0);
            $table->decimal('discount_amount', 12, 2)->default(0);
            $table->decimal('amount', 12, 2)->default(0);
        
        });
        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoice_items');
    }
};
