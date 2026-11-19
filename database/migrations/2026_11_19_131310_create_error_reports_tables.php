<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('error_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();    
            $table->foreignId('division_id')->constrained()->restrictOnDelete(); 
            $table->foreignId('group_id')->constrained()->restrictOnDelete();     
            $table->foreignId('supplier_id')->constrained()->restrictOnDelete();  
            $table->date('report_date');
            $table->string('container_number')->nullable();                       
            $table->unsignedInteger('quantity');
            $table->string('unit');                                              
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index('report_date');
            $table->index(['group_id', 'report_date']);
            $table->index(['supplier_id', 'report_date']);
            $table->index(['user_id', 'report_date']);
        });

        Schema::create('report_photos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('error_report_id')->constrained()->cascadeOnDelete();
            $table->string('path');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('report_photos');
        Schema::dropIfExists('error_reports');
    }
};