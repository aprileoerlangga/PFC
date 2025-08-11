<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Member extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'member';
    protected $primaryKey = 'id_member';
    public $incrementing = false;
    protected $fillable = ['id_member', 'nama_member', 'no_telpon', 'jenis_member', 'status', 'tanggal_input'];

    const UMUM = 1;
    const PETUGAS = 2;

    const JENIS_MEMBER = [
        'umum' => 1,
        'petugas' => 2,
        'kusus' => 3
    ];

    const STATUS_MEMBER = [
        'aktif' => 1,
        'nonaktif' => 2
    ];

    public function getNamaMemberAttribute($value)
    {
        return strtoupper($value);
    }

    public function getPendaftarans()
    {
        return $this->hasMany(Pendaftaran::class, 'id_member', 'id_member');
    }

    public function getStrikeList()
    {
        return $this->hasMany(StrikeList::class, 'id_member', 'id_member');
    }

    public function getEvent()
    {
        return $this->hasOne(Event::class, 'id_petugas_pfc', 'id_member');
    }
}
