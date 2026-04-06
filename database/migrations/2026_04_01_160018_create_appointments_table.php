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
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();
            
            // بيانات المريض: يجب أن تكون جميعها nullable للمواعيد المتاحة (available)
            $table->foreignId('patient_id')->nullable()->constrained('users')->onDelete('cascade'); 
            $table->string('patient_name')->nullable();
            $table->string('patient_surname')->nullable();
            $table->string('patient_phone')->nullable();
            
            // بيانات الطبيب والوقت: حقول إجبارية لا تقبل null
            $table->foreignId('doctor_id')->constrained('users')->onDelete('cascade');
            $table->dateTime('appointment_time');
            
            // الحالة: الحالة الافتراضية هي 'available' عند توليد المواعيد
            $table->enum('status', [
                'available', 
                'waiting', 
                'in_progress', 
                'completed', 
                'cancelled'
            ])->default('available');
            
            // التصحيح الحاسم: جعل رقم الدور nullable للسماح بتصفيره عند الإلغاء
            $table->integer('queue_number')->nullable(); 
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};