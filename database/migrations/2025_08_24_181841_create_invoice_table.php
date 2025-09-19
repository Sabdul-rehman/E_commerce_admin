<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('invoice', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_no')->unique();
            $table->string('manual_invoice_no')->nullable(); // M.Inv #
            $table->unsignedBigInteger('customer_id')->nullable(); 
            // no foreign key constraint
            
            $table->string('file_type')->nullable();
            $table->string('address')->nullable();
            $table->string('telephone')->nullable();
            $table->text('remarks')->nullable();

            // Totals section
            $table->decimal('sub_total', 12, 2)->default(0);
            $table->decimal('advance_tax', 12, 2)->default(0);
            $table->decimal('discount_percent', 5, 2)->default(0);
            $table->decimal('discount_amount', 12, 2)->default(0);
            $table->decimal('previous_balance', 12, 2)->default(0);
            $table->decimal('total_balance', 12, 2)->default(0);

            $table->date('invoice_date')->nullable();
            $table->boolean('is_posted')->default(false);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoice');
    }
};
