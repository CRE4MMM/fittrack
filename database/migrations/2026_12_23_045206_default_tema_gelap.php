<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('tema', 10)->default('dark')->change();
        });

        DB::table('users')->update(['tema' => 'dark']);
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('tema', 10)->default('light')->change();
        });
    }
};