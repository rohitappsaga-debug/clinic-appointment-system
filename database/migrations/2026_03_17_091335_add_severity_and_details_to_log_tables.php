<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('error_logs', function (Blueprint $table) {
            $table->string('severity')->default('info')->after('clinic_id');
            $table->string('file')->nullable()->after('message');
        });

        Schema::table('activity_logs', function (Blueprint $table) {
            $table->string('severity')->default('info')->after('clinic_id');
            $table->text('description')->nullable()->after('activity');
        });

        Schema::table('api_logs', function (Blueprint $table) {
            $table->string('severity')->default('info')->after('clinic_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('error_logs', function (Blueprint $table) {
            $table->dropColumn(['severity', 'file']);
        });

        Schema::table('activity_logs', function (Blueprint $table) {
            $table->dropColumn(['severity', 'description']);
        });

        Schema::table('api_logs', function (Blueprint $table) {
            $table->dropColumn('severity');
        });
    }
};
