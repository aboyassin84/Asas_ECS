<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('document_types', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // مثلاً: قرار تعيين
            $table->text('description')->nullable(); // وصف اختياري
            $table->string('department')->nullable(); // القسم: HR, Finance...
            $table->boolean('is_active')->default(true); // مفعل افتراضيًا
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('document_types');
    }
};