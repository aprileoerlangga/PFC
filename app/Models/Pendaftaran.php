<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pendaftaran extends Model
{
    use HasFactory;
    protected $table = 'pendaftaran_perlombaan';
    protected $primaryKey = 'id_pendaftaran_perlombaan';

    protected $fillable = [
        'id_perlombaan',
        'id_member',
        'tipe',
        'tanggal_pendaftaran',
        'nama_peserta_placeholder',
        'jumlah_stik_pancing',
        'jumlah_kelompok',
        'status_pendaftaran',
        'no_pendaftaran'
    ];

    const TIPE_PENDAFTARAN = [
        'Individu' => 1,
        'Tim' => 2,
    ];


    public function getPendaftarans()
    {
        return $this->belongsTo(Member::class, 'id_member', 'id_member');
    }

    public function getMember()
    {
        return $this->hasOne(Member::class, 'id_member', 'id_member');
    }

    public function getLisNoLapak()
    {
        return $this->hasMany(Lapak::class, 'id_pendaftaran_perlombaan', 'id_pendaftaran_perlombaan');
    }

    public function getNoLapak()
    {
        return $this->hasOne(Lapak::class, 'id_pendaftaran_perlombaan', 'id_pendaftaran_perlombaan');
    }

    public function getEvent()
    {
        return $this->belongsTo(Event::class, 'id_perlombaan', 'id_perlombaan');
    }
}
