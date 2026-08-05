<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('task_submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('task_id')->constrained('tasks')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('proof_text')->nullable();
            $table->string('screenshot_path')->nullable();
            $table->string('username')->nullable();
            $table->enum('status', ['pending', 'approved', 'rejected', 'resubmit'])->default('pending');
            $table->text('admin_note')->nullable();
            $table->text('worker_note')->nullable();
            $table->unsignedTinyInteger('resubmission_count')->default(0);
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();

            $table->unique(['task_id', 'user_id']);
            $table->index(['user_id', 'status']);
            $table->index('status');
        });
    }

    public function down()
    {
        Schema::dropIfExists('task_submissions');
    }
};
