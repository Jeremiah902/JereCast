<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['admin', 'creator', 'user'])->default('user');
            $table->string('avatar')->nullable();
            $table->text('bio')->nullable();
            $table->string('channel_name')->nullable();
            $table->string('channel_banner')->nullable();
            $table->json('social_links')->nullable();
            $table->timestamp('last_login_at')->nullable();
            $table->enum('status', ['active', 'suspended', 'banned'])->default('active');
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'role', 
                'avatar', 
                'bio', 
                'channel_name', 
                'channel_banner',
                'social_links',
                'last_login_at',
                'status'
            ]);
        });
    }
};