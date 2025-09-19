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
        Schema::create('add_product', function (Blueprint $table) {
            $table->id();
            $table->string('category');
            $table->string('sub_Category');
            $table->string('item_Name');
            $table->string('unit');
            $table->integer('quantity');
            $table->string('convert_quantity');
            $table->integer('alert_quantity');
            $table->integer('purchase_Price');
            $table->integer('sale_price');
        }); 
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('add_product');
    }
};
