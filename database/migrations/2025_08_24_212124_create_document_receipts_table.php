<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('document_receipts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('document_id')->constrained('documents')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->enum('recipient_type', ['to', 'cc'])->default('to');
            $table->timestamp('received_at')->nullable(); // متى تم الاستلام (الفتح الأول)
            $table->timestamp('read_at')->nullable(); // متى تم القراءة
            $table->unique(['document_id', 'user_id']); // لا تكرار
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('document_receipts');
    }
};