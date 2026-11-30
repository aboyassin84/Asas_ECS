<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('documents', function (Blueprint $table) {
            $table->index('issued_at');
            $table->index('created_at');
            $table->index(['category', 'issued_at']);
            $table->index('type');
        });

        Schema::table('document_receipts', function (Blueprint $table) {
            $table->index(['user_id', 'recipient_type', 'read_at']);
            $table->index(['user_id', 'received_at']);
        });

        Schema::table('replies', function (Blueprint $table) {
            $table->index(['user_id', 'created_at']);
        });

        Schema::table('notifications', function (Blueprint $table) {
            $table->index(['user_id', 'type', 'read_at']);
        });
    }

    public function down(): void
    {
        Schema::table('documents', function (Blueprint $table) {
            $table->dropIndex(['issued_at']);
            $table->dropIndex(['created_at']);
            $table->dropIndex(['category', 'issued_at']);
            $table->dropIndex(['type']);
        });

        Schema::table('document_receipts', function (Blueprint $table) {
            $table->dropIndex(['user_id', 'recipient_type', 'read_at']);
            $table->dropIndex(['user_id', 'received_at']);
        });

        Schema::table('replies', function (Blueprint $table) {
            $table->dropIndex(['user_id', 'created_at']);
        });

        Schema::table('notifications', function (Blueprint $table) {
            $table->dropIndex(['user_id', 'type', 'read_at']);
        });
    }
};
