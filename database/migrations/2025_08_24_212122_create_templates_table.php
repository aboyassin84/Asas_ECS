<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('templates', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // مثلاً: قرار تعيين
            $table->foreignId('document_type_id')->constrained('document_types')->onDelete('cascade');
            $table->json('fields'); // ['employee_name', 'job_title', 'start_date', 'salary']
            $table->string('blade_view'); // مسار العرض: مثلاً templates.hr.hiring
            $table->boolean('is_active')->default(true);
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('templates');
    }
};