<?php

use App\Models\Target;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'email_verified_at')) {
                $table->timestamp('email_verified_at')->nullable();
            }
            $table->boolean('otp_aktif')->default(false);
        });

        Schema::table('target', function (Blueprint $table) {
            $table->timestamp('dikabari_at')->nullable();
        });

        // Akun lama dianggap terverifikasi agar tidak terkunci
        DB::table('users')->update(['email_verified_at' => now()]);

        // Target yang sudah tercapai tidak perlu dikirimi email lagi
        foreach (Target::all() as $target) {
            if ($target->progres()['tercapai']) {
                DB::table('target')->where('id', $target->id)->update(['dikabari_at' => now()]);
            }
        }
    }

    public function down(): void
    {
        Schema::table('users', fn (Blueprint $table) => $table->dropColumn('otp_aktif'));
        Schema::table('target', fn (Blueprint $table) => $table->dropColumn('dikabari_at'));
    }
};
