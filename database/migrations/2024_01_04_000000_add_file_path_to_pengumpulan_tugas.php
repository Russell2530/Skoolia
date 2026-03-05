<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        // Tambah kolom file_path ke tabel pengumpulan_tugas jika belum ada
        if (!Schema::hasColumn('pengumpulan_tugas', 'file_path')) {
            Schema::table('pengumpulan_tugas', function (Blueprint $table) {
                $table->string('file_path')->nullable()->after('catatan');
            });
        }
    }

    public function down(): void {
        Schema::table('pengumpulan_tugas', function (Blueprint $table) {
            $table->dropColumn('file_path');
        });
    }
};
