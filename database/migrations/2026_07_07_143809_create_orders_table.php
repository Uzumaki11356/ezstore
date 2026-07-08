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
    Schema::create('orders', function (Blueprint $table) {
        $table->id();

        $table->string('customer_name');
        $table->string('phone');
        $table->string('order_number')->unique();
        $table->decimal('total_price',8,2);

        $table->foreignId('game_id')->constrained()->onDelete('cascade');
        $table->foreignId('package_id')->constrained()->onDelete('cascade');

        $table->string('player_id');
        $table->string('server_id')->nullable();

        $table->string('payment_method');

        $table->enum('status', [
            'Pending',
            'Paid',
            'Completed'
        ])->default('Pending');

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
