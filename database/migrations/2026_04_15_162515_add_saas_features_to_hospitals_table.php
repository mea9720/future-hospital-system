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
        Schema::table('hospitals', function (Blueprint $table) {
            $table->string('domain')->nullable()->unique()->after('name');
            $table->string('primary_color')->default('#2563eb')->after('logo');
            $table->string('secondary_color')->default('#64748b')->after('primary_color');
            $table->string('font_family')->default('Cairo')->after('secondary_color');
            $table->text('custom_footer')->nullable()->after('font_family');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('hospitals', function (Blueprint $table) {
            $table->dropColumn(['domain', 'primary_color', 'secondary_color', 'font_family', 'custom_footer']);
        });
    }
};
