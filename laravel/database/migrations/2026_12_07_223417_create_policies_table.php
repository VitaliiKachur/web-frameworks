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
        Schema::create('policies', function (Blueprint $table) {
            $table->id();
            $table->string('policy_number', 50)->unique();
            $table->date('start_date');
            $table->date('end_date');
            $table->decimal('premium', 10, 2);
            $table->decimal('coverage_amount', 12, 2);
            $table->string('status', 20)->default('active');
            $table->timestamps();

            $table
                ->foreignId('client_id')
                ->constrained('clients')
                ->restrictOnDelete();

            $table
                ->foreignId('agent_id')
                ->nullable()
                ->constrained('agents')
                ->nullOnDelete();

            $table
                ->foreignId('policy_type_id')
                ->constrained('policy_types')
                ->restrictOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('policies');
    }
};
