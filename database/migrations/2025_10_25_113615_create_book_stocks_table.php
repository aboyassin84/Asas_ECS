<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('book_stocks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('book_type_id')->constrained()->onDelete('cascade');
            $table->unsignedInteger('total_books')->default(0);
            $table->unsignedBigInteger('next_serial')->default(1);
            $table->timestamps();
        });

        Schema::create('book_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('book_type_id')->constrained()->onDelete('cascade');
            $table->enum('transaction_type', ['receipt', 'delivery']);
            $table->unsignedInteger('books_count');
            $table->unsignedBigInteger('start_serial');
            $table->unsignedBigInteger('end_serial');
            $table->string('location'); // <-- هنا: اسم المشروع/الفرع كنص
            $table->string('recipient')->nullable(); // لو حابب تسجل "علاء" كاسم شخص
            $table->text('notes')->nullable();
            $table->date('date');
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('book_transactions');
        Schema::dropIfExists('book_stocks');
    }
};