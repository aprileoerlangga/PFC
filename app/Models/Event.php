<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Event extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'perlombaan';
    protected $primaryKey = 'id_perlombaan';

    const STATUS_PUBLISH = [
        'Draft'     => 1,
        'Publish'   => 2
    ];

    const STATUS_CODE_WAITING = 0;
    const STATUS_CODE_LIVE = 1;
    const STATUS_CODE_DONE = 2;
    const STATUS_CODE_STOP = 3;

    const STATUS_CODE_DRAFT = 1;
    const STATUS_CODE_PUBLISH = 2;

    const STATUS_LIVE = [
        0 => 'Menunggu',
        1 => 'Mulai', // sedang berlangsung/berjalan
        2 => 'Selesai',
        3 => 'Berhenti',
        4 => 'Kadaluarsa',
    ];

    const STATUS_LIVE_V2 = [
        'Menunggu'  => 0,
        'Mulai'     => 1, // sedang berlangsung/berjalan
        'Selesai'    => 2,
        'Berhenti'    => 3,
        'Kadaluarsa'    => 4,
    ];

    public function getJenisLomba()
    {
        return $this->hasOne(JenisEvent::class, 'id_jenis_lomba', 'id_jenis_lomba');
    }

    public function getPetugasPFC()
    {
        return $this->hasOne(Member::class, 'id_member', 'id_petugas_pfc');
    }

    public function getPendaftarans()
    {
        return $this->hasMany(Pendaftaran::class, 'id_perlombaan', 'id_perlombaan')->orderBy('no_pendaftaran', 'asc');
    }

    public function getPendaftaran()
    {
        return $this->hasOne(Pendaftaran::class, 'id_perlombaan', 'id_perlombaan');
    }

    public function getStrikeList()
    {
        return $this->hasMany(StrikeList::class, 'id_perlombaan', 'id_perlombaan');
    }
    public function winner()
{
    return $this->hasOne(StrikeList::class, 'id_perlombaan', 'id_perlombaan')
                ->orderBy('berat', 'DESC')
                ->orderBy('tanggal_waktu_input', 'ASC');
}
}
