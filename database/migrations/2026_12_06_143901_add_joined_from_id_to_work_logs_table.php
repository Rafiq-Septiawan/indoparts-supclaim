<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('work_logs', function (Blueprint $table) {
            $table->foreignId('joined_from_id')
                ->nullable()
                ->after('work_filter')
                ->constrained('work_logs')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('work_logs', function (Blueprint $table) {
            $table->dropConstrainedForeignId('joined_from_id');
        });
    }
};