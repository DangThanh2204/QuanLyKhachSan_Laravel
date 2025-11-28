<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ThanhToan extends Model
{
    protected $table = 'ThanhToan';
    protected $primaryKey = 'MaThanhToan';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'MaThanhToan',
        'MaDatPhong',
        'SoTien',
        'PhuongThuc',
        'NgayThanhToan'
    ];

    // Quan hệ với DatPhong
    public function datPhong()
    {
        return $this->belongsTo(DatPhong::class, 'MaDatPhong', 'MaDatPhong');
    }

    // Quan hệ với HoaDon
    public function hoaDon()
    {
        return $this->hasOne(HoaDon::class, 'MaThanhToan', 'MaThanhToan');
    }
}