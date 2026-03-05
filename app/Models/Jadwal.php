<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Jadwal extends Model
{
    protected $table = 'jadwal';

    protected $fillable = [
        'guru_id','nama_pelajaran','kelas',
        'hari','jam_mulai','jam_selesai','ruang','is_active',
    ];

    protected $casts = ['is_active' => 'boolean'];

    public function guru(): BelongsTo
    {
        return $this->belongsTo(User::class, 'guru_id');
    }

    public static function hariList(): array
    {
        return ['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
    }
}