<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('task_categories')->onDelete('cascade');
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->decimal('reward', 12, 2)->default(0);
            $table->unsignedInteger('estimated_time')->default(1);
            $table->enum('difficulty', ['easy', 'medium', 'hard'])->default('easy');
            $table->timestamp('expiry_date')->nullable();
            $table->text('instructions');
            $table->enum('verification_method', ['screenshot', 'username', 'auto', 'manual'])->default('screenshot');
            $table->string('external_link')->nullable();
            $table->unsignedInteger('total_slots')->default(0);
            $table->unsignedInteger('completed_slots')->default(0);
            $table->boolean('featured')->default(false);
            $table->enum('status', ['pending', 'active', 'paused', 'inactive', 'completed', 'rejected'])->default('active');
            $table->timestamps();

            // Customer (advertiser) task fields
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('task_type')->nullable();
            $table->string('url')->nullable();
            $table->decimal('budget', 14, 2)->default(0);
            $table->decimal('budget_spent', 14, 2)->default(0);
            $table->decimal('service_fee', 14, 2)->default(0);
            $table->decimal('service_fee_percent', 5, 2)->default(0);
            $table->decimal('total_cost', 14, 2)->default(0);
            $table->timestamp('start_date')->nullable();
            $table->timestamp('end_date')->nullable();
            $table->string('target_country')->nullable();
            $table->string('target_device')->nullable();
            $table->enum('approval_mode', ['auto', 'manual'])->default('manual');
            $table->boolean('screenshot_required')->default(true);
            $table->boolean('low_budget_notified')->default(false);
            $table->unsignedInteger('max_daily_participants')->nullable();
            $table->text('rejection_reason')->nullable();

            $table->index(['status', 'category_id']);
            $table->index('featured');
        });
    }

    public function down()
    {
        Schema::dropIfExists('tasks');
    }
};
