<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('deposits', function (Blueprint $table) {
            $table->id();
            $table->string('deposit_id', 32)->unique();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('method')->default('usdt'); // usdt
            $table->string('network')->default('TRC20'); // TRC20, BEP20
            $table->decimal('amount', 18, 8);
            $table->string('wallet_address')->nullable();
            $table->string('transaction_reference')->nullable(); // TXID / transaction hash
            $table->string('screenshot_path')->nullable();
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->text('admin_note')->nullable();
            $table->timestamp('processed_at')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'status']);
            $table->index('status');
        });
    }

    public function down()
    {
        Schema::dropIfExists('deposits');
    }
};