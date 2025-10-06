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
        Schema::create('subscriptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('type'); // 'free', 'premium', 'enterprise'
            $table->timestamp('start_date')->nullable();
            $table->timestamp('end_date')->nullable();
            $table->boolean('is_active')->default(false);
            $table->decimal('amount', 10, 2)->nullable(); // For paid subscriptions
            $table->string('payment_method')->nullable(); // For payment tracking
            $table->string('payment_status')->default('pending'); // 'pending', 'paid', 'failed', 'cancelled'
            $table->string('payment_reference')->nullable(); // External payment reference
            $table->json('features_access')->nullable(); // Store which premium features the user has access to
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('subscriptions');
    }
};
