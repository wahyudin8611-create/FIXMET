<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Allow 'guided_repair' alongside the original repairability values.
     */
    public function up(): void
    {
        Schema::table('diagnoses', function (Blueprint $table) {
            $table->string('repairability', 40)->default('self_repair')->change();
        });
    }

    public function down(): void
    {
        Schema::table('diagnoses', function (Blueprint $table) {
            $table->enum('repairability', ['self_repair', 'professional_only', 'do_not_repair'])->default('self_repair')->change();
        });
    }
};
