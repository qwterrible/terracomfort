<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAddressesTable extends Migration
{
    public function up()
    {
        Schema::create('addresses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('title')->nullable();
            $table->string('country')->default('Россия');
            $table->string('city');
            $table->string('street');
            $table->string('house');
            $table->string('apartment')->nullable();
            $table->string('postal_code')->nullable();
            $table->boolean('is_default')->default(false);
            $table->timestamps();
            
            // Индекс для ускорения поиска
            $table->index('user_id');
        });
    }

    public function down()
    {
        Schema::dropIfExists('addresses');
    }
}