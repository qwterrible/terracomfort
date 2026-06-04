<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCategoryCharacteristicsTable extends Migration
{
    public function up()
    {
        Schema::create('category_characteristics', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->onDelete('cascade'); // Связь с категорией
            $table->string('group')->nullable(); // Группа характеристик (например, "Общие характеристики")
            $table->string('name'); // Название характеристики (например, "Размер")
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('category_characteristics');
    }
}