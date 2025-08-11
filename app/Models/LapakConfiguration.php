<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LapakConfiguration extends Model
{
    use HasFactory;

    protected $fillable = [
        'no_lapak',
        'is_active',
        'keterangan'
    ];

    protected $casts = [
        'is_active' => 'boolean'
    ];

    public static function getActiveLapaks()
    {
        return self::where('is_active', true)->pluck('no_lapak')->toArray();
    }

    public static function getInactiveLapaks()
    {
        return self::where('is_active', false)->pluck('no_lapak')->toArray();
    }

    public static function initializeDefaultConfig()
    {
        // Initialize all lapaks as active if not exists
        for ($i = 1; $i <= 138; $i++) {
            self::firstOrCreate(
                ['no_lapak' => $i],
                ['is_active' => true, 'keterangan' => null]
            );
        }
    }
}
