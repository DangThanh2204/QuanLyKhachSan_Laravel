<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HoaDon extends Model
{
    protected $table = 'HoaDon';
    protected $primaryKey = 'MaHoaDon';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'MaHoaDon',
        'MaThanhToan',
        'MaKhachHang',
        'TongTien',
        'NgayXuat'
    ];

    // Quan hệ với KhachHang
    public function khachHang()
    {
        return $this->belongsTo(KhachHang::class, 'MaKhachHang', 'MaKhachHang');
    }

    // Quan hệ với ThanhToan
    public function thanhToan()
    {
        return $this->belongsTo(ThanhToan::class, 'MaThanhToan', 'MaThanhToan');
    }
}