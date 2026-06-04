<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateOrdersTable extends Migration
{
    public function up()
    {
        // Проверяем, существует ли таблица orders
        if (Schema::hasTable('orders')) {
            Schema::table('orders', function (Blueprint $table) {
                // Добавляем колонку user_id если её нет
                if (!Schema::hasColumn('orders', 'user_id')) {
                    $table->foreignId('user_id')->constrained()->onDelete('cascade');
                }
                
                // Добавляем колонку order_number если её нет
                if (!Schema::hasColumn('orders', 'order_number')) {
                    $table->string('order_number')->unique();
                }
                
                // Добавляем колонку total_amount если её нет
                if (!Schema::hasColumn('orders', 'total_amount')) {
                    $table->decimal('total_amount', 10, 2)->default(0);
                }
                
                // Добавляем колонку original_amount если её нет
                if (!Schema::hasColumn('orders', 'original_amount')) {
                    $table->decimal('original_amount', 10, 2)->default(0);
                }
                
                // Добавляем колонку discount_amount если её нет
                if (!Schema::hasColumn('orders', 'discount_amount')) {
                    $table->decimal('discount_amount', 10, 2)->default(0);
                }
                
                // Добавляем колонку discount_percent если её нет
                if (!Schema::hasColumn('orders', 'discount_percent')) {
                    $table->decimal('discount_percent', 5, 2)->default(0);
                }
                
                // Добавляем колонку status если её нет
                if (!Schema::hasColumn('orders', 'status')) {
                    $table->string('status')->default('pending');
                }
                
                // Добавляем колонку delivered_at если её нет
                if (!Schema::hasColumn('orders', 'delivered_at')) {
                    $table->timestamp('delivered_at')->nullable();
                }
            });
        }
    }

    public function down()
    {
        if (Schema::hasTable('orders')) {
            Schema::table('orders', function (Blueprint $table) {
                $columns = ['user_id', 'order_number', 'total_amount', 'original_amount', 
                           'discount_amount', 'discount_percent', 'status', 'delivered_at'];
                
                foreach ($columns as $column) {
                    if (Schema::hasColumn('orders', $column)) {
                        if ($column === 'user_id') {
                            $table->dropForeign(['user_id']);
                        }
                        $table->dropColumn($column);
                    }
                }
            });
        }
    }
}