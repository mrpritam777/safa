<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('withdrawals', function (Blueprint $table) {
            $table->id();
            $table->string('withdrawal_id', 32)->unique();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('method')->default('usdt'); // usdt
            $table->string('network')->default('TRC20'); // TRC20, BEP20
            $table->string('wallet_address')->nullable();
            $table->string('tx_hash', 128)->nullable();
            $table->decimal('amount', 18, 8);
            $table->decimal('charge', 18, 8)->default(0);
            $table->decimal('net_amount', 18, 8);
            $table->json('account_details')->nullable();
            $table->enum('status', ['pending', 'approved', 'processing', 'completed', 'rejected'])->default('pending');
            $table->text('admin_note')->nullable();
            $table->timestamp('processed_at')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'status']);
            $table->index('status');
        });
    }

    public function down()
    {
        Schema::dropIfExists('withdrawals');
    }
};