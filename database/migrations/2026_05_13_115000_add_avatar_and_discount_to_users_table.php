// database/migrations/2024_01_01_000001_add_avatar_and_discount_to_users_table.php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAvatarAndDiscountToUsersTable extends Migration
{
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('avatar')->nullable()->after('email');
            $table->string('phone')->nullable()->after('avatar');
            $table->decimal('total_spent', 10, 2)->default(0)->after('phone');
            $table->decimal('discount_percent', 5, 2)->default(0)->after('total_spent');
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['avatar', 'phone', 'total_spent', 'discount_percent']);
        });
    }
}