<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('user_categories', function (Blueprint $table) {
            if (!Schema::hasColumn('user_categories', 'page_permissions')) {
                $table->json('page_permissions')->nullable()->after('role');
            }
        });
    }

    public function down(): void
    {
        Schema::table('user_categories', function (Blueprint $table) {
            if (Schema::hasColumn('user_categories', 'page_permissions')) {
                $table->dropColumn('page_permissions');
            }
        });
    }
};
