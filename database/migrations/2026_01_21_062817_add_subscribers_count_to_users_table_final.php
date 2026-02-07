<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasColumn('users', 'subscribers_count')) {
            Schema::table('users', function (Blueprint $table) {
                $table->integer('subscribers_count')->default(0)->after('channel_banner');
            });
        }
    }

    public function down()
    {
        if (Schema::hasColumn('users', 'subscribers_count')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('subscribers_count');
            });
        }
    }
};