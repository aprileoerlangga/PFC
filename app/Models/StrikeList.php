<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StrikeList extends Model
{
    use HasFactory;
    protected $table = 'strike_list';
    protected $primaryKey = 'id_strike_list';

    public function lapak()
    {
        return $this->hasOne(Lapak::class, 'id_penentuan_lapak', 'id_penentuan_lapak');
    }

    public function member()
    {
        return $this->belongsTo(Member::class, 'id_member', 'id_member');
    }

    public function ismember()
    {
        return $this->hasOne(Member::class, 'id_member', 'id_member');
    }
}
