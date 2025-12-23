<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Support\Facades\Hash;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles;

    protected $guard_name = 'web';

    protected $fillable = [
        'nama',
        'nip',
        'email',
        'password',
        'role',
        'telepon',
        'jabatan',
        'unit_kerja',
        // ❌ HAPUS 'id_pegawai' — tidak ada di database
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /**
     * Relasi User → Pegawai (1:1)
     * pegawai.user_id → users.id
     */
    public function pegawai()
    {
        return $this->hasOne(Pegawai::class, 'user_id', 'id');
    }

    /**
     * Relasi Cutinya User (jika role pegawai)
     * cuti.pegawai_id → pegawai.id
     */
    public function cuti()
    {
        return $this->hasMany(Cuti::class, 'pegawai_id', 'id');
    }

    /**
     * Relasi: User sebagai atasan langsung
     */
    public function cutiSebagaiAtasanLangsung()
    {
        return $this->hasMany(Cuti::class, 'id_atasan_langsung', 'id');
    }

    /**
     * Relasi: User sebagai pemberi cuti
     */
    public function cutiSebagaiPemberiCuti()
    {
        return $this->hasMany(Cuti::class, 'id_pemberi_cuti', 'id');
    }

    /**
     * Mutator otomatis hash password
     */
    public function setPasswordAttribute($value)
    {
        if (!empty($value)) {
            $this->attributes['password'] = Hash::needsRehash($value)
                ? Hash::make($value)
                : $value;
        }
    }

    public function getNameAttribute()
    {
        return $this->attributes['nama'] ?? null;
    }

    public function setNameAttribute($value)
    {
        $this->attributes['nama'] = $value;
    }

    public function isRole($role)
    {
        return $this->role === $role;
    }
}
