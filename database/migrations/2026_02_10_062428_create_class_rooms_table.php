<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('class_rooms', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // نام کلاس
            $table->string('teacher')->nullable(); // استاد کلاس
            $table->text('description')->nullable(); // توضیح کوتاه
            $table->integer('capacity')->default(30); // ظرفیت کلاس
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();
        });

        // جدول واسط برای ارتباط چند به چند شاگردان و کلاس‌ها
        Schema::create('class_student', function (Blueprint $table) {
            $table->id();
            $table->foreignId('class_room_id')->constrained()->onDelete('cascade');
            $table->foreignId('student_id')->constrained()->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('class_student');
        Schema::dropIfExists('class_rooms');
    }
};
