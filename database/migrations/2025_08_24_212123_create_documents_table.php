<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->string('title'); // مثلاً: قرار تعيين أحمد محمد
            $table->text('content')->nullable(); // ملاحظات إضافية
            $table->string('type'); // واردة / صادرة
            $table->string('document_number')->unique(); // S-2025-0001
            $table->foreignId('template_id')->nullable()->constrained('templates')->onDelete('set null');
            $table->json('data')->nullable(); // البيانات المعبأة من القالب
            $table->foreignId('sender_id')->constrained('users')->onDelete('cascade');
            $table->string('sender_type')->default('user'); // user, department
            $table->string('recipient_type'); // user, department, branch
            $table->json('recipient_ids'); // معرفات المستلمين
            $table->json('cc_recipients')->nullable();
            $table->string('priority')->default('عادية'); // عادية، عالية، فورية
            $table->string('status')->default('مرسلة'); // مرسلة، مستلمة، مقروءة، مغلقة
            $table->string('category')->nullable(); // HR, Finance...
            $table->string('department')->nullable();
            $table->string('branch')->nullable();
            $table->timestamp('issued_at')->nullable(); // تاريخ الإصدار
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('documents');
    }
};