<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('book_returns', function (Blueprint $table) {
            $table->id();
            $table->foreignId('book_transaction_id')->constrained()->onDelete('cascade');
            $table->foreignId('book_type_id')->constrained()->onDelete('cascade');
            $table->string('employee_name');
            $table->string('location');
            $table->integer('books_count');
            $table->integer('start_serial');
            $table->integer('end_serial');
            $table->date('received_date');
            $table->integer('returned_books_count')->default(0); // عدد الدفاتر المرتجعة
            $table->integer('returned_start_serial')->nullable(); // أول سريال مرجع
            $table->integer('returned_end_serial')->nullable();
            $table->date('return_date')->nullable();
            $table->boolean('is_returned')->default(false);
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index('employee_name');
            $table->index('is_returned');
        });
    }

    public function down()
    {
        Schema::dropIfExists('book_returns');
    }
};