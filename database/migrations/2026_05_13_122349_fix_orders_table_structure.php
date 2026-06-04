<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class FixOrdersTableStructure extends Migration
{
    public function up()
    {
        Schema::table('orders', function (Blueprint $table) {
            // Удаляем старое поле total_price если оно существует
            if (Schema::hasColumn('orders', 'total_price')) {
                $table->dropColumn('total_price');
            }
            
            // Добавляем недостающие поля если их нет
            if (!Schema::hasColumn('orders', 'total_amount')) {
                $table->decimal('total_amount', 10, 2)->default(0);
            }
            
            if (!Schema::hasColumn('orders', 'original_amount')) {
                $table->decimal('original_amount', 10, 2)->default(0);
            }
            
            if (!Schema::hasColumn('orders', 'discount_amount')) {
                $table->decimal('discount_amount', 10, 2)->default(0);
            }
            
            if (!Schema::hasColumn('orders', 'discount_percent')) {
                $table->decimal('discount_percent', 5, 2)->default(0);
            }
            
            if (!Schema::hasColumn('orders', 'status')) {
                $table->string('status')->default('pending');
            }
            
            if (!Schema::hasColumn('orders', 'order_number')) {
                $table->string('order_number')->unique();
            }
        });
    }

    public function down()
    {
        Schema::table('orders', function (Blueprint $table) {
            if (!Schema::hasColumn('orders', 'total_price')) {
                $table->decimal('total_price', 10, 2);
            }
            
            $columns = ['total_amount', 'original_amount', 'discount_amount', 'discount_percent', 'status', 'order_number'];
            foreach ($columns as $column) {
                if (Schema::hasColumn('orders', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
}