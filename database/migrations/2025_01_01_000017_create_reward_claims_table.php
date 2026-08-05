<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('reward_claims', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('type'); // spin_wheel, lucky_box, achievement, weekly_bonus
            $table->string('period')->nullable();
            $table->decimal('reward', 12, 2)->default(0);
            $table->string('label')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'type', 'period']);
            $table->index(['user_id', 'type']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('reward_claims');
    }
};
