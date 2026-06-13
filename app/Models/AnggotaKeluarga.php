<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AnggotaKeluarga extends Model
{
    use HasFactory;

    protected $table = 'anggota_keluarga';

    protected $primaryKey = 'id_anggota_keluarga';

    protected $fillable = [
        'id_warga',
        'nik',
        'nama',
        'hubungan',
        'telepon',
        'tempat_lahir',
        'tanggal_lahir',
        'agama',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
    ];

    public function warga(): BelongsTo
    {
        return $this->belongsTo(Warga::class, 'id_warga', 'id_warga');
    }
}
