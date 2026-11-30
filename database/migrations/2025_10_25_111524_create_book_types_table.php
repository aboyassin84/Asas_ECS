<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('book_types', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique(); // مثال: "إيصالات دفع"
            $table->unsignedInteger('serials_per_book'); // عدد السريالات في كل دفتر
            $table->unsignedInteger('minimum_order')->default(1);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('book_types');
    }
};