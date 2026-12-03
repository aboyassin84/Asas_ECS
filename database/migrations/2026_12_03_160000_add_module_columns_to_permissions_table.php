<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('permissions')) {
            return;
        }

        Schema::table('permissions', function (Blueprint $table) {
            if (! Schema::hasColumn('permissions', 'label')) {
                $table->string('label')->nullable()->after('name');
            }
            if (! Schema::hasColumn('permissions', 'group_name')) {
                $table->string('group_name')->nullable()->after('label');
            }
            if (! Schema::hasColumn('permissions', 'module')) {
                $table->string('module', 60)->nullable()->index()->after('group_name');
            }
            if (! Schema::hasColumn('permissions', 'action')) {
                $table->string('action', 20)->nullable()->after('module');
            }
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('permissions')) {
            return;
        }

        Schema::table('permissions', function (Blueprint $table) {
            foreach (['label', 'group_name', 'module', 'action'] as $column) {
                if (Schema::hasColumn('permissions', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
