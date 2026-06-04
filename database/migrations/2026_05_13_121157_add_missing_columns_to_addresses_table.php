<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddMissingColumnsToAddressesTable extends Migration
{
    public function up()
    {
        Schema::table('addresses', function (Blueprint $table) {
            // Проверяем и добавляем колонку user_id если её нет
            if (!Schema::hasColumn('addresses', 'user_id')) {
                $table->foreignId('user_id')->constrained()->onDelete('cascade');
            }
            
            // Проверяем и добавляем колонку title
            if (!Schema::hasColumn('addresses', 'title')) {
                $table->string('title')->nullable();
            }
            
            // Проверяем и добавляем колонку country
            if (!Schema::hasColumn('addresses', 'country')) {
                $table->string('country')->default('Россия');
            }
            
            // Проверяем и добавляем колонку city
            if (!Schema::hasColumn('addresses', 'city')) {
                $table->string('city');
            }
            
            // Проверяем и добавляем колонку street
            if (!Schema::hasColumn('addresses', 'street')) {
                $table->string('street');
            }
            
            // Проверяем и добавляем колонку house
            if (!Schema::hasColumn('addresses', 'house')) {
                $table->string('house');
            }
            
            // Проверяем и добавляем колонку apartment
            if (!Schema::hasColumn('addresses', 'apartment')) {
                $table->string('apartment')->nullable();
            }
            
            // Проверяем и добавляем колонку postal_code
            if (!Schema::hasColumn('addresses', 'postal_code')) {
                $table->string('postal_code')->nullable();
            }
            
            // Проверяем и добавляем колонку is_default (если ещё нет)
            if (!Schema::hasColumn('addresses', 'is_default')) {
                $table->boolean('is_default')->default(false);
            }
        });
    }

    public function down()
    {
        Schema::table('addresses', function (Blueprint $table) {
            $columns = ['user_id', 'title', 'country', 'city', 'street', 'house', 'apartment', 'postal_code', 'is_default'];
            
            foreach ($columns as $column) {
                if (Schema::hasColumn('addresses', $column)) {
                    if ($column === 'user_id') {
                        $table->dropForeign(['user_id']);
                    }
                    $table->dropColumn($column);
                }
            }
        });
    }
}