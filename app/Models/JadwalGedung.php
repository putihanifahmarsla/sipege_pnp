<?php

namespace App\Models;

use App\Models\Gedung;
use App\Models\Peminjaman;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JadwalGedung extends Model
{
    use HasFactory;
    protected $table = 'jadwal_gedung';
    protected $primaryKey = 'id';
    protected $keyType = 'string';
    public $incrementing = false;
    protected $fillable = [
        'gedung_id',
        'peminjaman_id',
        'tanggal',
        'jam_mulai',
        'jam_selesai',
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
        return $this->belongsTo(Peminjaman::class);
    }
    public function gedung()
    {
        return $this->belongsTo(Gedung::class);
    }
}
