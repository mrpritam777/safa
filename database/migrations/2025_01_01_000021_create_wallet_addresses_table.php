<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('wallet_addresses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('label', 100);
            $table->string('wallet_address', 255);
            $table->string('network', 20); // TRC20, BEP20
            $table->boolean('is_default')->default(false);
            $table->timestamps();

            $table->index(['user_id', 'network']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('wallet_addresses');
    }
};