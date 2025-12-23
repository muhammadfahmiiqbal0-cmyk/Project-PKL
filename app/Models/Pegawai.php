<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pegawai extends Model
{
    use HasFactory;

    protected $table = 'pegawai';

    protected $fillable = [
        'user_id',
        'nama',
        'nip',
        'jabatan',
        'unit_kerja',
        'status',
        'jatah_cuti',
        'kuota_cuti',
        'atasan_id',          // kolom benar
    ];

    protected $appends = ['sisa_cuti'];

    protected $casts = [
        'jatah_cuti' => 'integer',
        'kuota_cuti' => 'integer',
    ];

    /**
     * Pegawai → User (belongsTo)
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Pegawai → Cuti (hasMany)
     */
    public function cuti()
    {
        return $this->hasMany(Cuti::class, 'pegawai_id');
    }

    /**
     * Pegawai → Catatan Cuti (hasMany)
     */
    public function catatanCuti()
    {
        return $this->hasMany(CatatanCuti::class, 'pegawai_id');
    }

    /**
     * Hitung sisa cuti otomatis
     */
    public function getSisaCutiAttribute(): int
    {
        $tahun = date('Y');

        $catatan = $this->catatanCuti()->where('tahun', $tahun)->first();
        $terpakai = $catatan?->terpakai ?? 0;

        return max(0, ($this->kuota_cuti ?? 0) - $terpakai);
    }

    /**
     * Relasi: Atasan langsung (pegawai juga)
     */
    public function atasan()
    {
        return $this->belongsTo(Pegawai::class, 'atasan_id');
    }

    /**
     * Relasi: Daftar bawahan pegawai
     */
    public function bawahan()
    {
        return $this->hasMany(Pegawai::class, 'atasan_id');
    }
}
