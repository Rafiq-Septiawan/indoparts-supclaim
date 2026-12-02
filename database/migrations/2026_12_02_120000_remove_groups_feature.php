<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('placements', 'group_id')) {
            Schema::table('placements', function (Blueprint $table) {
                $table->dropForeign(['group_id']);
                $table->dropIndex('placements_group_id_position_end_date_index');
                $table->dropColumn('group_id');
                $table->index(['division_id', 'position', 'end_date'], 'placements_division_id_position_end_date_index');
            });
        }

        if (Schema::hasColumn('error_reports', 'group_id')) {
            Schema::table('error_reports', function (Blueprint $table) {
                $table->dropForeign(['group_id']);
                $table->dropIndex('error_reports_group_id_report_date_index');
                $table->dropColumn('group_id');
                $table->index(['division_id', 'report_date'], 'error_reports_division_id_report_date_index');
            });
        }

        if (Schema::hasColumn('work_logs', 'group_id')) {
            Schema::table('work_logs', function (Blueprint $table) {
                $table->dropConstrainedForeignId('group_id');
            });
        }

        Schema::dropIfExists('groups');
    }

    public function down(): void
    {
        if (! Schema::hasTable('groups')) {
            Schema::create('groups', function (Blueprint $table) {
                $table->id();
                $table->foreignId('division_id')->constrained()->restrictOnDelete();
                $table->string('name');
                $table->boolean('is_active')->default(true);
                $table->timestamps();

                $table->unique(['division_id', 'name']);
            });
        }

        if (! Schema::hasColumn('placements', 'group_id')) {
            Schema::table('placements', function (Blueprint $table) {
                $table->dropIndex('placements_division_id_position_end_date_index');
                $table->foreignId('group_id')->nullable()->after('division_id')->constrained()->restrictOnDelete();
                $table->index(['group_id', 'position', 'end_date'], 'placements_group_id_position_end_date_index');
            });
        }

        if (! Schema::hasColumn('error_reports', 'group_id')) {
            Schema::table('error_reports', function (Blueprint $table) {
                $table->dropIndex('error_reports_division_id_report_date_index');
                $table->foreignId('group_id')->nullable()->after('division_id')->constrained()->restrictOnDelete();
                $table->index(['group_id', 'report_date'], 'error_reports_group_id_report_date_index');
            });
        }

        if (! Schema::hasColumn('work_logs', 'group_id')) {
            Schema::table('work_logs', function (Blueprint $table) {
                $table->foreignId('group_id')->nullable()->after('division_id')->constrained();
            });
        }
    }
};
