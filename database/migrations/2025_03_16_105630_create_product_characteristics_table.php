<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductCharacteristicsTable extends Migration
{
    public function up()
    {
        Schema::create('product_characteristics', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->onDelete('cascade'); // Связь с товаром
            $table->foreignId('characteristic_id')->constrained('category_characteristics')->onDelete('cascade'); // Связь с характеристикой
            $table->string('value'); // Значение характеристики (например, "49х82х60 см")
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('product_characteristics');
    }
}