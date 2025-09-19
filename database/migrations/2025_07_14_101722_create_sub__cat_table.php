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
        if (!Schema::hasTable('sub_cat')) {
            Schema::create('sub_cat', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('mainCat_id')->nullable();
                $table->string('sub_name');
            });
        }
        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sub__cat');
    }
};
