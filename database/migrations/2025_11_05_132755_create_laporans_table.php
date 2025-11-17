<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('laporans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('judul');
            $table->text('deskripsi');
            $table->string('kategori'); // jalan, drainase, penerangan, dll
            $table->string('lokasi');
            $table->string('rt');
            $table->string('rw');
            $table->string('kelurahan');
            $table->enum('tingkat_urgensi', ['rendah', 'sedang', 'tinggi', 'darurat']);
            $table->json('foto')->nullable(); // array foto
            $table->enum('status', ['pending', 'diproses_rt', 'diteruskan_kelurahan', 'sedang_dikerjakan', 'selesai', 'ditolak'])->default('pending');
            $table->text('catatan_rt')->nullable();
            $table->text('catatan_kelurahan')->nullable();
            $table->timestamp('tanggal_diteruskan')->nullable();
            $table->timestamp('tanggal_selesai')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('laporans');
    }
};
