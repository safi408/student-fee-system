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
        Schema::create('students', function (Blueprint $table) {
            $table->id();
                    $table->string('name');
        $table->string('class');
        $table->decimal('fee_amount', 10, 2);
        $table->enum('payment_method', ['cash', 'online'])->nullable();
        $table->enum('payment_status', ['unpaid', 'paid', 'failed'])->default('unpaid');
        $table->string('transaction_id')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
