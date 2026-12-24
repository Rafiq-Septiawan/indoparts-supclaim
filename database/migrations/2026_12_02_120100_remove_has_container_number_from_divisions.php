<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('divisions', 'has_container_number')) {
            Schema::table('divisions', function (Blueprint $table) {
                $table->dropColumn('has_container_number');
            });
        }
    }

    public function down(): void
    {
        if (! Schema::hasColumn('divisions', 'has_container_number')) {
            Schema::table('divisions', function (Blueprint $table) {
                $table->boolean('has_container_number')->default(false)->after('name');
            });
        }
    }
};
