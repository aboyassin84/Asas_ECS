<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('user_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('official_name')->nullable(); // الاسم الرسمي
            $table->string('job_title')->nullable();     // الوظيفة
            $table->string('department')->nullable();    // القسم
            $table->string('branch')->nullable();        // الفرع
            $table->string('signature_path')->nullable(); // مسار التوقيع
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('user_profiles');
    }
};