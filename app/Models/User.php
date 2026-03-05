<?php
namespace App\Models;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name','email','password','role',
        'nip','nis','kelas','mata_pelajaran',
        'phone','avatar','is_active',
    ];

    protected $hidden = ['password','remember_token'];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password'          => 'hashed',
        'is_active'         => 'boolean',
    ];

    public function isAdmin(): bool  { return $this->role === 'admin'; }
    public function isGuru(): bool   { return $this->role === 'guru'; }
    public function isSiswa(): bool  { return $this->role === 'siswa'; }

    public function getRoleLabelAttribute(): string
    {
        return match($this->role) {
            'admin' => 'Admin', 'guru' => 'Guru', 'siswa' => 'Siswa',
            default => ucfirst($this->role),
        };
    }
}