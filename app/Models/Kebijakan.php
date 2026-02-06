<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kebijakan extends Model
{
    protected $table = 'kebijakan';
    protected $primaryKey = 'id_kebijakan';
    
    protected $fillable = [
        'max_wkt_pjm',
        'max_jml_koleksi',
        'denda',
        'updated_at', // ✅ tambahkan ini
    ];

    protected $casts = [
        'max_wkt_pjm' => 'integer',
        'max_jml_koleksi' => 'integer',
        'denda' => 'decimal:2',
    ];

    // Karena hanya ada updated_at, set timestamps ke false
    public $timestamps = false;
    
    // Get kebijakan aktif (terbaru)
    public static function aktif()
    {
        return self::orderBy('updated_at', 'desc')->first();
    }

    // Format denda untuk display
    public function getDendaFormattedAttribute()
    {
        return 'Rp ' . number_format($this->denda, 0, ',', '.');
    }
}