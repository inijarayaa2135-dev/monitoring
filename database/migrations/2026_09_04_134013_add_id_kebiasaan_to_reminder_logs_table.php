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
        Schema::table('reminder_logs', function ($table) {
            $table->unsignedBigInteger('id_kebiasaan')
                ->after('id_siswa');
        });
    }

    public function down(): void
    {
        Schema::table('reminder_logs', function ($table) {
            $table->dropColumn('id_kebiasaan');
        });
    }
};
