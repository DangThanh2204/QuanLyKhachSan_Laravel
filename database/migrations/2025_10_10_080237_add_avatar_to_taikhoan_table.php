<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('taikhoan', function (Blueprint $table) {
            $table->string('Avatar')->nullable()->after('SoDienThoai');
        });
    }

    public function down()
    {
        Schema::table('taikhoan', function (Blueprint $table) {
            $table->dropColumn('Avatar');
        });
    }
};