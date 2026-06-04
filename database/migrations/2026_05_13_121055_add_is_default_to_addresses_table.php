<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIsDefaultToAddressesTable extends Migration
{
    public function up()
    {
        Schema::table('addresses', function (Blueprint $table) {
            if (!Schema::hasColumn('addresses', 'is_default')) {
                // Убираем "after" чтобы не было ошибки
                $table->boolean('is_default')->default(false);
                $table->index('is_default');
            }
        });
    }

    public function down()
    {
        Schema::table('addresses', function (Blueprint $table) {
            if (Schema::hasColumn('addresses', 'is_default')) {
                $table->dropColumn('is_default');
            }
        });
    }
}