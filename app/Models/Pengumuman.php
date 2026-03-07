<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pengumuman extends Model
{
    protected $table = 'pengumuman';

    protected $fillable = [
        'guru_id', 'judul', 'isi', 'target_kelas', 'prioritas', 'published_at',
    ];

    protected $casts = [
        'published_at' => 'datetime',
    ];

    public function guru(): BelongsTo
    {
        return $this->belongsTo(User::class, 'guru_id');
    }

    public function isUntukSemua(): bool
    {
        return $this->target_kelas === 'semua';
    }

    public function prioritasBadgeColor(): string
    {
        return match($this->prioritas) {
            'mendesak' => '#f87171',
            'penting'  => '#F59E0B',
            default    => '#4DB8E8',
        };
    }

    public function prioritasBg(): string
    {
        return match($this->prioritas) {
            'mendesak' => 'rgba(239,68,68,.12)',
            'penting'  => 'rgba(245,158,11,.12)',
            default    => 'rgba(77,184,232,.12)',
        };
    }
}
