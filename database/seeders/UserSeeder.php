<?php
namespace Database\Seeders;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder {
    public function run(): void {
        User::create(['name'=>'Admin Skoolia','email'=>'admin@skoolia.id','password'=>Hash::make('admin123'),'role'=>'admin','is_active'=>true]);
        User::create(['name'=>'Budi Santoso','email'=>'budi.guru@skoolia.id','password'=>Hash::make('guru123'),'role'=>'guru','nip'=>'198501012010011001','mata_pelajaran'=>'Matematika','is_active'=>true]);
        User::create(['name'=>'Clarabelle Valencia','email'=>'clara.siswa@skoolia.id','password'=>Hash::make('siswa123'),'role'=>'siswa','nis'=>'20240001','kelas'=>'X IPA 1','is_active'=>true]);
    }
}