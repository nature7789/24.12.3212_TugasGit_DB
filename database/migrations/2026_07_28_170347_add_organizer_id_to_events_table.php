<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('events', function (Blueprint $table) {
            // PERBAIKAN: Hapus '->after('partner_id')' agar tidak bergantung pada kolom lain yang mungkin belum ada
            $table->foreignId('organizer_id')->nullable()->constrained('organizers')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {
            // PERBAIKAN: Hapus foreign key dan kolom organizer_id saat rollback
            $table->dropForeign(['organizer_id']);
            $table->dropColumn('organizer_id');
        });
    }
};