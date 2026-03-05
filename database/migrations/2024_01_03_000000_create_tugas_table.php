<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('tugas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('guru_id')->constrained('users')->onDelete('cascade');
            $table->string('judul');
            $table->text('deskripsi')->nullable();
            $table->string('kelas');
            $table->string('mata_pelajaran');
            $table->date('deadline');
            $table->enum('status', ['aktif', 'selesai', 'draft'])->default('aktif');
            $table->timestamps();
        });

        Schema::create('pengumpulan_tugas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tugas_id')->constrained('tugas')->onDelete('cascade');
            $table->foreignId('siswa_id')->constrained('users')->onDelete('cascade');
            $table->text('catatan')->nullable();
            $table->enum('status', ['dikumpulkan', 'dinilai'])->default('dikumpulkan');
            $table->integer('nilai')->nullable();
            $table->text('feedback')->nullable();
            $table->timestamp('dikumpulkan_at')->nullable();
            $table->timestamps();
            $table->unique(['tugas_id', 'siswa_id']);
        });
    }

    public function down(): void {
        Schema::dropIfExists('pengumpulan_tugas');
        Schema::dropIfExists('tugas');
    }
};
