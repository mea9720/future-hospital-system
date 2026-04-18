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
        Schema::table('users', function (Blueprint $table) {
            // حذف الاندكس القديم
            $table->dropUnique(['email']);
            
            // إضافة اندكس مركب جديد (الايميل + رقم المشفى)
            $table->unique(['email', 'hospital_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['email', 'hospital_id']);
            $table->unique('email');
        });
    }
};
