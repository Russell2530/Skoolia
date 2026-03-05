<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tugas extends Model
{
    protected $fillable = [
        'guru_id', 'judul', 'deskripsi', 'kelas',
        'mata_pelajaran', 'deadline', 'status',
    ];

    protected $casts = [
        'deadline' => 'date',
    ];

    public function guru(): BelongsTo
    {
        return $this->belongsTo(User::class, 'guru_id');
    }

    public function pengumpulan(): HasMany
    {
        return $this->hasMany(PengumpulanTugas::class);
    }

    public function isDeadlinePassed(): bool
    {
        return $this->deadline->isPast();
    }
}
