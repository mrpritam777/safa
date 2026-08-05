<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->string('txn_id', 32)->unique();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('type'); // deposit, withdrawal, task_reward, referral_bonus, daily_bonus, spin_reward, lucky_box, achievement, admin_adjustment
            $table->string('balance_type')->default('balance'); // balance, pending, bonus, referral
            $table->enum('direction', ['credit', 'debit'])->default('credit');
            $table->decimal('amount', 14, 2)->default(0);
            $table->decimal('balance_after', 14, 2)->nullable();
            $table->string('description')->nullable();
            $table->string('reference_type')->nullable();
            $table->unsignedBigInteger('reference_id')->nullable();
            $table->enum('status', ['pending', 'completed', 'failed', 'cancelled'])->default('completed');
            $table->timestamps();

            $table->index(['user_id', 'created_at']);
            $table->index('type');
        });
    }

    public function down()
    {
        Schema::dropIfExists('transactions');
    }
};
