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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->onDelete('cascade');
            $table->string('transaction_id')->unique()->nullable();
            $table->string('payment_type')->nullable(); // bank_transfer, credit_card, gopay, etc
            $table->enum('status', [
                'pending',
                'processing',
                'success',
                'failed',
                'expired',
                'cancelled',
                'refunded'
            ])->default('pending');
            $table->decimal('amount', 12, 2);
            $table->string('payment_method')->nullable();
            $table->string('bank')->nullable();
            $table->string('va_number')->nullable();
            $table->text('payment_url')->nullable();
            $table->json('midtrans_response')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamp('expired_at')->nullable();
            $table->text('failure_reason')->nullable();
            $table->timestamps();
            
            // Indexes
            $table->unique('order_id');
            $table->index('transaction_id');
            $table->index('status');
            $table->index(['order_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
