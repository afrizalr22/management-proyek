<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('project_workers', function (Blueprint $table): void {
            $table->date('scheduled_start_date')->nullable();
            $table->date('scheduled_end_date')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
         Schema::table('project_workers', function (Blueprint $table): void {
            $table->dropColumn([
                'scheduled_start_date',
                'scheduled_end_date',
            ]);
        });
    }
};
