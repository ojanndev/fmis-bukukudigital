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
        Schema::create('financial_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('type'); // 'p&l' (profit & loss), 'cash_flow', 'balance_sheet'
            $table->string('period_type'); // 'daily', 'weekly', 'monthly', 'quarterly', 'yearly'
            $table->date('start_date');
            $table->date('end_date');
            $table->json('data'); // Store the report data as JSON
            $table->decimal('total_income', 15, 2)->nullable();
            $table->decimal('total_expenses', 15, 2)->nullable();
            $table->decimal('net_profit', 15, 2)->nullable();
            $table->string('file_path')->nullable(); // Path to the generated PDF
            $table->boolean('is_premium')->default(false); // Whether this report required premium access
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('financial_reports');
    }
};
