<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('company')->nullable();
            $table->string('username')->nullable()->unique();
            $table->string('email')->nullable()->unique();
            $table->string('mobile')->nullable()->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->timestamp('mobile_verified_at')->nullable();
            $table->string('password');
            $table->string('avatar')->nullable();
            $table->enum('role', ['user', 'admin', 'customer'])->default('user');
            $table->enum('status', ['active', 'pending', 'suspended', 'banned'])->default('active');

            $table->decimal('balance', 14, 2)->default(0);
            $table->decimal('pending_balance', 14, 2)->default(0);
            $table->decimal('bonus_balance', 14, 2)->default(0);
            $table->decimal('referral_balance', 14, 2)->default(0);

            $table->decimal('total_earned', 14, 2)->default(0);
            $table->decimal('total_withdrawn', 14, 2)->default(0);
            $table->decimal('total_deposited', 14, 2)->default(0);
            $table->unsignedInteger('tasks_completed')->default(0);

            $table->string('referral_code', 12)->nullable()->unique();
            $table->foreignId('referred_by')->nullable()->constrained('users')->nullOnDelete();

            $table->enum('kyc_status', ['none', 'pending', 'approved', 'rejected'])->default('none');
            $table->integer('checkin_streak')->default(0);
            $table->timestamp('last_checkin_at')->nullable();
            $table->timestamp('last_login_at')->nullable();

            $table->rememberToken();
            $table->timestamps();

            $table->index(['status', 'role']);
            $table->index('referred_by');
        });
    }

    public function down()
    {
        Schema::dropIfExists('users');
    }
};
