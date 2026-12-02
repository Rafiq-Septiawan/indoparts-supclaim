<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('error_reports', function (Blueprint $table) {
            $table->dropForeign(['supplier_id']);
        });

        Schema::table('error_reports', function (Blueprint $table) {
            $table->unsignedBigInteger('supplier_id')->nullable()->change();
            $table->string('custom_supplier_name')->nullable()->after('supplier_id');
            $table->string('custom_supplier_type', 20)->nullable()->after('custom_supplier_name');
            $table->foreign('supplier_id')->references('id')->on('suppliers')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('error_reports', function (Blueprint $table) {
            $table->dropForeign(['supplier_id']);
        });

        Schema::table('error_reports', function (Blueprint $table) {
            $table->dropColumn(['custom_supplier_name', 'custom_supplier_type']);
            $table->unsignedBigInteger('supplier_id')->nullable(false)->change();
            $table->foreign('supplier_id')->references('id')->on('suppliers')->restrictOnDelete();
        });
    }
};
