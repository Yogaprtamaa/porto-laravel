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
        Schema::create('tbl_data_pribadi', function (Blueprint $table): void {
            $table->increments('id_data');
            $table->string('nama', 100);
            $table->string('nim', 20);
            $table->string('profesi', 100);
            $table->string('lokasi', 100);
            $table->string('email', 100);
            $table->string('github', 100);
            $table->text('deskripsi');
            $table->string('foto', 255)->default('assets/image.png');
        });

        Schema::create('tbl_pendidikan', function (Blueprint $table): void {
            $table->increments('id_pendidikan');
            $table->string('jenjang', 30);
            $table->string('institusi', 100);
            $table->string('jurusan', 100);
            $table->year('tahun_mulai');
            $table->year('tahun_selesai')->nullable();
            $table->string('keterangan', 255)->default('');
        });

        Schema::create('tbl_skill', function (Blueprint $table): void {
            $table->increments('id_skill');
            $table->string('nama_skill', 100);
            $table->string('level', 30);
            $table->string('keterangan', 150)->default('');
            $table->integer('urutan')->default(0);
        });

        Schema::create('tbl_hobi', function (Blueprint $table): void {
            $table->increments('id_hobi');
            $table->string('hobi', 100);
            $table->integer('urutan')->default(0);
        });

        Schema::create('tbl_portofolio', function (Blueprint $table): void {
            $table->increments('id_portofolio');
            $table->string('judul', 150);
            $table->text('deskripsi');
            $table->string('gambar', 255);
            $table->string('tags', 255)->default('');
            $table->string('link', 255)->default('#');
            $table->string('label_link', 80)->default('Lihat proyek');
            $table->enum('gaya_link', ['primary', 'outline'])->default('primary');
            $table->integer('urutan')->default(0);
        });

        Schema::create('tbl_kontak', function (Blueprint $table): void {
            $table->increments('id_kontak');
            $table->string('nama', 100);
            $table->string('email', 150);
            $table->text('pesan');
            $table->timestamp('dibuat_pada')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tbl_kontak');
        Schema::dropIfExists('tbl_portofolio');
        Schema::dropIfExists('tbl_hobi');
        Schema::dropIfExists('tbl_skill');
        Schema::dropIfExists('tbl_pendidikan');
        Schema::dropIfExists('tbl_data_pribadi');
    }
};
