
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Header Kegiatan Kebun
        Schema::create('kegiatan_kebun', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_kegiatan')->unique();

            $table->foreignId('aktifitas_id')
                ->constrained('aktivitas')
                ->restrictOnDelete();

            $table->date('tanggal');
            $table->timestamps();
        });

        // 2. Detail Kegiatan Kebun
        Schema::create('kegiatan_kebun_details', function (Blueprint $table) {
            $table->id();

            $table->foreignId('kegiatan_kebun_id')
                ->constrained('kegiatan_kebun')
                ->cascadeOnDelete();

            $table->foreignId('pekerja_id')
                ->constrained('pekerja')
                ->restrictOnDelete();

            $table->timestamps();

            $table->unique(['kegiatan_kebun_id', 'pekerja_id']);
        });

        // 3. Detail Bahan Per Pekerja
        Schema::create('kegiatan_kebun_detail_alats', function (Blueprint $table) {
            $table->id();

            $table->foreignId('kegiatan_kebun_detail_id')
                ->constrained('kegiatan_kebun_details')
                ->cascadeOnDelete();

            $table->foreignId('alat_id')
                ->constrained('alat')
                ->restrictOnDelete();

            $table->timestamps();
        });

        Schema::create('kegiatan_kebun_detail_bahans', function (Blueprint $table) {
            $table->id();

            $table->foreignId('kegiatan_kebun_detail_id')
                ->constrained('kegiatan_kebun_details')
                ->cascadeOnDelete();

            $table->foreignId('bahan_id')
                ->constrained('bahan')
                ->restrictOnDelete();

            $table->decimal('jumlah', 14, 3);

            $table->foreignId('satuan_id')
                ->constrained('general_parameter_details')
                ->restrictOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kegiatan_kebun_detail_alats');
        Schema::dropIfExists('kegiatan_kebun_detail_bahans');
        Schema::dropIfExists('kegiatan_kebun_details');
        Schema::dropIfExists('kegiatan_kebun');
    }
};
