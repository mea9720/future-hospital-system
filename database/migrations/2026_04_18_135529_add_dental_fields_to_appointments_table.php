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
        Schema::table('appointments', function (Blueprint $table) {
            $table->string('dental_procedure')->nullable()->after('queue_number');
            $table->integer('duration_minutes')->default(30)->after('dental_procedure');
            $table->integer('dental_chair')->default(1)->after('duration_minutes');
        });
    }

    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->dropColumn(['dental_procedure', 'duration_minutes', 'dental_chair']);
        });
    }
};
