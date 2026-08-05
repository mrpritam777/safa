<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('type'); // earnings, withdrawals, deposits, users, tasks, revenue
            $table->string('title');
            $table->json('data')->nullable();
            $table->string('file_path')->nullable();
            $table->timestamps();

            $table->index(['type', 'created_at']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('reports');
    }
};
