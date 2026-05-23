<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * تشغيل التهجير لإنشاء جدول الطلاب.
     */
    public function up(): void
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('phone');
            $table->string('course');
            $table->timestamps(); // ينشئ تلقائياً حقلي created_at و updated_at
        });
    }

    /**
     * التراجع عن التهجير وحذف الجدول.
     */
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
