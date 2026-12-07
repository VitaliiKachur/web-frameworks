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
        Schema::create('insurance_cases', function (Blueprint $table) {
            $table->id();
            $table->date('case_date');
            $table->string('description', 255);
            $table->decimal('claim_amount', 12, 2);
            $table->decimal('payout_amount', 12, 2)->nullable();
            $table->string('status', 20)->default('pending');
            $table->timestamps();

            $table
                ->foreignId('policy_id')
                ->constrained('policies')
                ->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('insurance_cases');
    }
};
