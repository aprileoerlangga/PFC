<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JenisEvent extends Model
{
    use HasFactory;
    protected $table = 'jenis_lomba';
    protected $primaryKey = 'id_jenis_lomba';
}
