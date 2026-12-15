<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kategori_latihan', function (Blueprint $table) {
            $table->id();
            $table->string('nama')->unique();
            $table->timestamps();
        });

        Schema::create('latihan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kategori_id')->constrained('kategori_latihan')->cascadeOnDelete();
            $table->string('nama_latihan');
            $table->decimal('kalori_per_menit', 5, 2);
            $table->timestamps();
        });

        Schema::create('log_latihan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('latihan_id')->constrained('latihan')->restrictOnDelete();
            $table->date('tanggal');
            $table->unsignedSmallInteger('durasi');
            $table->decimal('jarak', 6, 2)->nullable();
            $table->unsignedInteger('repetisi')->nullable();
            $table->unsignedInteger('kalori_terbakar');
            $table->text('catatan')->nullable();
            $table->string('foto_bukti')->nullable();
            $table->timestamps();
        });

        Schema::create('pengukuran_tubuh', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->date('tanggal');
            $table->decimal('berat', 5, 2);
            $table->decimal('lingkar_pinggang', 5, 2)->nullable();
            $table->text('catatan')->nullable();
            $table->timestamps();
        });

        Schema::create('target', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('jenis_target', 30);
            $table->decimal('nilai_target', 10, 2);
            $table->date('tenggat');
            $table->string('status', 10)->default('belum');
            $table->timestamps();
        });

        Schema::create('template_latihan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('nama_template');
            $table->text('deskripsi')->nullable();
            $table->timestamps();
        });

        Schema::create('template_latihan_item', function (Blueprint $table) {
            $table->id();
            $table->foreignId('template_id')->constrained('template_latihan')->cascadeOnDelete();
            $table->foreignId('latihan_id')->constrained('latihan')->restrictOnDelete();
            $table->unsignedSmallInteger('durasi_default');
            $table->decimal('jarak_default', 6, 2)->nullable();
            $table->unsignedInteger('repetisi_default')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['template_latihan_item', 'template_latihan', 'target', 'pengukuran_tubuh', 'log_latihan', 'latihan', 'kategori_latihan'] as $tabel) {
            Schema::dropIfExists($tabel);
        }
    }
};
