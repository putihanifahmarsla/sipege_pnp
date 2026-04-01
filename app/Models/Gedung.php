<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Peminjaman;
use App\Models\JadwalGedung;
use App\Models\Fasilitas;

class Gedung extends Model
{
    use HasFactory;
    protected $table = 'gedung';
    protected $primaryKey = 'id';
    protected $keyType = 'string';
    public $incrementing = false;
    protected $fillable = [
        'nama_ruangan',
        'lokasi_gedung',
        'jenis_ruangan',
        'kapasitas',
        'keterangan',
        'status',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->{$model->getKeyName()})) {
                $model->{$model->getKeyName()} = (string) \Illuminate\Support\Str::uuid();
            }
        });
    }

    public function peminjaman()
    {
        return $this->hasMany(Peminjaman::class);
    }
    public function jadwal()
    {
        return $this->hasMany(JadwalGedung::class, 'gedung_id');
    }
    public function fasilitas()
    {
        return $this->belongsToMany(Fasilitas::class, 'gedung_fasilitas', 'gedung_id', 'fasilitas_id');
    }
}
