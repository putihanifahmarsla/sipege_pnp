<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Gedung;
use App\Models\JadwalGedung;
use App\Models\LogValidasi;

class Peminjaman extends Model
{
    use HasFactory;
    protected $table = 'peminjaman';
    protected $primaryKey = 'id';
    protected $keyType = 'string';
    public $incrementing = false;
    protected $fillable = [
        'user_id',
        'gedung_id',
        'tanggal_mulai',
        'tanggal_selesai',
        'jam_mulai',
        'jam_selesai',
        'jumlah_peserta',
        'jenis_kegiatan',
        'surat_permohonan',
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

    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    public function gedung()
    {
        return $this->belongsTo(Gedung::class, 'gedung_id');
    }
    public function jadwalGedung()
    {
        return $this->hasMany(JadwalGedung::class, 'peminjaman_id');
    }
    public function logValidasi()
    {
        return $this->hasMany(LogValidasi::class, 'peminjaman_id');
    }
}
