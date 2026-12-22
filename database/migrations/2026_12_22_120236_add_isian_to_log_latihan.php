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
        Schema::table('log_latihan', function (Blueprint $table) {
            $table->unsignedSmallInteger('jumlah_set')->nullable();
            $table->decimal('beban', 5, 1)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('log_latihan', function (Blueprint $table) {
            $table->dropColumn(['jumlah_set', 'beban']);
        });
    }
};
