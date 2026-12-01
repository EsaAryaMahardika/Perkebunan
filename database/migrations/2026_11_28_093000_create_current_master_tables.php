<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('pekerja')) {
            Schema::create('pekerja', function (Blueprint $table) {
                $table->id();
                $table->uuid('uuid')->unique();
                $table->string('nik')->unique();
                $table->string('nama');
                $table->string('nomor_hp')->nullable();
                $table->string('posisi');
                $table->date('tanggal_bergabung')->nullable();
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (!Schema::hasTable('general_parameters')) {
            Schema::create('general_parameters', function (Blueprint $table) {
                $table->id();
                $table->uuid('uuid')->unique();
                $table->string('kode')->unique();
                $table->string('deskripsi');
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (!Schema::hasTable('general_parameter_details')) {
            Schema::create('general_parameter_details', function (Blueprint $table) {
                $table->id();
                $table->uuid('uuid')->unique();
                $table->foreignId('general_parameter_id')
                    ->constrained('general_parameters')
                    ->restrictOnDelete();
                $table->string('kode');
                $table->string('deskripsi');
                $table->timestamps();
                $table->softDeletes();
                $table->unique(['general_parameter_id', 'kode']);
            });
        }

        if (!Schema::hasTable('lahan')) {
            Schema::create('lahan', function (Blueprint $table) {
                $table->id();
                $table->uuid('uuid')->unique();
                $table->string('kode')->unique();
                $table->decimal('luas', 12, 2);
                $table->string('lokasi')->nullable();
                $table->foreignId('status')
                    ->constrained('general_parameter_details')
                    ->restrictOnDelete();
                $table->foreignId('jenis_tanah')
                    ->constrained('general_parameter_details')
                    ->restrictOnDelete();
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (!Schema::hasTable('alat')) {
            Schema::create('alat', function (Blueprint $table) {
                $table->id();
                $table->uuid('uuid')->unique();
                $table->string('kode')->unique();
                $table->string('nama');
                $table->string('nopol')->nullable();
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (!Schema::hasTable('bahan')) {
            Schema::create('bahan', function (Blueprint $table) {
                $table->id();
                $table->uuid('uuid')->unique();
                $table->string('kode')->unique();
                $table->string('nama');
                $table->decimal('stok', 14, 3)->default(0);
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (!Schema::hasTable('aktivitas')) {
            Schema::create('aktivitas', function (Blueprint $table) {
                $table->id();
                $table->uuid('uuid')->unique();
                $table->string('kode')->unique();
                $table->string('nama');
                $table->string('rate');
                $table->timestamps();
                $table->softDeletes();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('lahan');
        Schema::dropIfExists('general_parameter_details');
        Schema::dropIfExists('general_parameters');
        Schema::dropIfExists('pekerja');
        Schema::dropIfExists('alat');
        Schema::dropIfExists('bahan');
        Schema::dropIfExists('aktivitas');
    }
};
