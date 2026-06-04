<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('sessions')) {
            return;
        }

        if (DB::getDriverName() === 'sqlite') {
            Schema::table('sessions', function (Blueprint $table): void {
                $table->dropIndex(['user_id']);
                $table->dropColumn('user_id');
            });

            Schema::table('sessions', function (Blueprint $table): void {
                $table->string('user_id')->nullable()->index()->after('id');
            });

            return;
        }

        DB::statement('ALTER TABLE sessions MODIFY user_id VARCHAR(255) NULL');
    }

    public function down(): void
    {
        if (!Schema::hasTable('sessions')) {
            return;
        }

        if (DB::getDriverName() === 'sqlite') {
            Schema::table('sessions', function (Blueprint $table): void {
                $table->dropIndex(['user_id']);
                $table->dropColumn('user_id');
            });

            Schema::table('sessions', function (Blueprint $table): void {
                $table->foreignId('user_id')->nullable()->index()->after('id');
            });

            return;
        }

        DB::statement('ALTER TABLE sessions MODIFY user_id BIGINT UNSIGNED NULL');
    }
};
