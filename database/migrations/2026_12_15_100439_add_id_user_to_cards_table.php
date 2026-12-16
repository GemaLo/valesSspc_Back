<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('cards', 'id_user')) {
            Schema::table('cards', function (Blueprint $table) {
                $table->unsignedBigInteger('id_user')->nullable();
            });
        }

        Schema::table('cards', function (Blueprint $table) {
            $table->foreign('id_user')
                ->references('id_user')
                ->on('users')
                ->onDelete('cascade')
                ->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('cards', function (Blueprint $table) {
            $table->dropForeign(['id_user']);
            if (Schema::hasColumn('cards', 'id_user')) {
                $table->dropColumn('id_user');
            }
        });
    }
};
