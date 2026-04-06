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
    Schema::create('patients', function (Illuminate\Database\Schema\Blueprint $table) {
        $table->id();
        $table->string('name'); // الاسم الكامل
        $table->string('phone')->unique(); // رقم الهاتف (فريد لمنع التكرار)
        $table->string('email')->nullable()->unique(); 
        $table->date('dob')->nullable(); // تاريخ الميلاد
        $table->text('medical_history')->nullable(); // السجل الطبي العام
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('patients');
    }
};
