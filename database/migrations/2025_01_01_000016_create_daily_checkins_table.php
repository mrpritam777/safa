<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('daily_checkins', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->date('checkin_date');
            $table->decimal('reward', 12, 2)->default(0);
            $table->unsignedInteger('streak')->default(1);
            $table->timestamps();

            $table->unique(['user_id', 'checkin_date']);
            $table->index(['user_id', 'checkin_date']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('daily_checkins');
    }
};
