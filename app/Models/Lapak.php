<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lapak extends Model
{
    use HasFactory;
    protected $table = 'penentuan_lapak';
    protected $primaryKey = 'id_penentuan_lapak';

    public function getAliasAttribute($value)
    {
        return strtoupper($value);
    }

    const JUMLAH_LAPAK = 138;

    // Status Lapak Constants
    const STATUS_LAPAK = [
        'non_vip' => 1,
        'vip' => 2,
        'tanpa_peserta' => 3
    ];

    const STATUS_LAPAK_LABELS = [
        1 => 'Non VIP',
        2 => 'VIP',
        3 => 'Tanpa Peserta'
    ];

    const MAP_LAPAK = [
        ['start' => 1, 'end' => 10],
        ['start' => 11, 'end' => 20],
        ['start' => 21, 'end' => 30],
        ['start' => 31, 'end' => 40],
        ['start' => 41, 'end' => 50],
        ['start' => 51, 'end' => 60],
        ['start' => 61, 'end' => 70],
        ['start' => 71, 'end' => 80],
        ['start' => 81, 'end' => 90],
        ['start' => 91, 'end' => 100],
        ['start' => 101, 'end' => 110],
        ['start' => 111, 'end' => 120],
        ['start' => 121, 'end' => 130],
        ['start' => 131, 'end' => 138]
    ];

    const MAP_LAPAK_V2 = [
        ['lapak' => 1, 'start' => 1, 'end' => 23, 'zona' => 'A'],
        ['lapak' => 2, 'start' => 24, 'end' => 62, 'zona' => 'B'],
        ['lapak' => 3, 'start' => 63, 'end' => 90, 'zona' => 'C'],
        ['lapak' => 4, 'start' => 91, 'end' => 107, 'zona' => 'D'],
        ['lapak' => 5, 'start' => 108, 'end' => 130, 'zona' => 'E'],
        ['lapak' => 6, 'start' => 131, 'end' => 138, 'zona' => 'F'],
    ];

    // Deprecated: Use LapakConfiguration model instead
    const NOT_LAPAK_RANDOM = [19, 20, 21, 22, 23, 52, 53, 54, 55, 56, 57, 58, 59, 60, 61, 62, 63, 64, 65, 66, 67, 68, 69, 70, 92, 93, 106, 107, 108, 109];

    /**
     * Get list of lapaks that should not be included in random assignment
     * Now dynamically reads from LapakConfiguration
     */
    public static function getNotRandomLapaks()
    {
        return LapakConfiguration::getInactiveLapaks();
    }

    /**
     * Get list of active lapaks for random assignment
     */
    public static function getActiveLapaks()
    {
        return LapakConfiguration::getActiveLapaks();
    }

    /**
     * Get status lapak label by value
     */
    public static function getStatusLapakLabel($status)
    {
        return self::STATUS_LAPAK_LABELS[$status] ?? 'Unknown';
    }

    /**
     * Get all status lapak options for dropdowns
     */
    public static function getStatusLapakOptions()
    {
        return self::STATUS_LAPAK_LABELS;
    }

    /**
     * Check if lapak is Non VIP
     */
    public function isNonVip()
    {
        return $this->status_lapak === self::STATUS_LAPAK['non_vip'];
    }

    /**
     * Check if lapak is VIP
     */
    public function isVip()
    {
        return $this->status_lapak === self::STATUS_LAPAK['vip'];
    }

    /**
     * Check if lapak is Tanpa Peserta
     */
    public function isTanpaPeserta()
    {
        return $this->status_lapak === self::STATUS_LAPAK['tanpa_peserta'];
    }

    public function getPendaftarans()
    {
        return $this->belongsTo(Pendaftaran::class, 'id_pendaftaran_perlombaan', 'id_pendaftaran_perlombaan');
    }

    public function get_list_Pendaftaran()
    {
        return $this->hasMany(Pendaftaran::class, 'id_pendaftaran_perlombaan', 'id_pendaftaran_perlombaan');
    }

    public function getStrikeList()
    {
        return $this->hasMany(StrikeList::class, 'id_penentuan_lapak', 'id_penentuan_lapak')->orderBy('tanggal_waktu_input', 'desc');
    }
}
