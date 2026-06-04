<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RecreateOrdersTableFixed extends Migration
{
    public function up()
    {
        // Отключаем проверку внешних ключей
        Schema::disableForeignKeyConstraints();
        
        // Удаляем таблицу order_items сначала (она зависит от orders)
        if (Schema::hasTable('order_items')) {
            Schema::dropIfExists('order_items');
        }
        
        // Теперь можно удалить orders
        if (Schema::hasTable('orders')) {
            Schema::dropIfExists('orders');
        }
        
        // Создаем orders заново
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('order_number')->unique();
            $table->decimal('total_amount', 10, 2);
            $table->decimal('original_amount', 10, 2);
            $table->decimal('discount_amount', 10, 2)->default(0);
            $table->decimal('discount_percent', 5, 2)->default(0);
            $table->string('status')->default('pending');
            $table->timestamp('delivered_at')->nullable();
            $table->timestamps();
            
            $table->index('user_id');
            $table->index('status');
            $table->index('order_number');
        });
        
        // Создаем order_items заново
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->onDelete('cascade');
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->integer('quantity')->default(1);
            $table->decimal('price', 10, 2);
            $table->timestamps();
            
            $table->index('order_id');
            $table->index('product_id');
        });
        
        // Включаем обратно проверку внешних ключей
        Schema::enableForeignKeyConstraints();
    }

    public function down()
    {
        Schema::disableForeignKeyConstraints();
        
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
        
        Schema::enableForeignKeyConstraints();
    }
}