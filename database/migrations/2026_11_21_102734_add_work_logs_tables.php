<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('divisions', function (Blueprint $table) {
            $table->boolean('can_do_picking')->default(false)->after('has_container_number');
        });

        Schema::create('work_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained();
            $table->foreignId('division_id')->constrained();
            $table->foreignId('group_id')->nullable()->constrained();
            $table->string('type', 10);                    
            $table->string('spk_code', 50);
            $table->string('item_name');
            $table->unsignedInteger('quantity');
            $table->string('status', 10)->default('running');
            $table->dateTime('started_at');
            $table->dateTime('finished_at')->nullable();
            $table->timestamps();

            $table->index(['spk_code', 'type']);
            $table->index(['user_id', 'status']);
        });

        Schema::create('work_log_segments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('work_log_id')->constrained()->cascadeOnDelete();
            $table->dateTime('started_at');
            $table->dateTime('ended_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('work_log_segments');
        Schema::dropIfExists('work_logs');

        Schema::table('divisions', function (Blueprint $table) {
            $table->dropColumn('can_do_picking');
        });
    }
};