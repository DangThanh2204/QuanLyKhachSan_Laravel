<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class DatPhong extends Model
{
    use HasFactory;

    protected $table = 'DatPhong';
    protected $primaryKey = 'MaDatPhong';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'MaDatPhong',
        'MaKhachHang',
        'MaPhong',
        'NgayDat',
        'NgayDen',
        'NgayDi',
        'TrangThai'
    ];

    protected $casts = [
        'NgayDat' => 'date',
        'NgayDen' => 'date',
        'NgayDi' => 'date',
    ];

    // Quan hệ với KhachHang
    public function khachHang()
    {
        return $this->belongsTo(KhachHang::class, 'MaKhachHang', 'MaKhachHang');
    }

    // Quan hệ với Phong
    public function phong()
    {
        return $this->belongsTo(Phong::class, 'MaPhong', 'MaPhong');
    }

    // Quan hệ với DatDichVu
    public function datDichVu()
    {
        return $this->hasMany(DatDichVu::class, 'MaDatPhong', 'MaDatPhong');
    }

    // Quan hệ với DichVu thông qua DatDichVu
    public function dichVu()
    {
        return $this->hasManyThrough(DichVu::class, DatDichVu::class, 'MaDatPhong', 'MaDichVu', 'MaDatPhong', 'MaDichVu');
    }

    // Quan hệ với ThanhToan
    public function thanhToan()
    {
        return $this->hasOne(ThanhToan::class, 'MaDatPhong', 'MaDatPhong');
    }

    // QUAN HỆ MỚI: Quan hệ với DanhGia
    public function danhGia()
    {
        return $this->hasOne(DanhGia::class, 'MaDatPhong', 'MaDatPhong');
    }

    // Tính tổng tiền
    public function tinhTongTien()
    {
        $soNgay = Carbon::parse($this->NgayDen)->diffInDays(Carbon::parse($this->NgayDi));
        $tienPhong = $this->phong->Gia * $soNgay;
        
        $tienDichVu = $this->datDichVu->sum('TongTien');
        
        return $tienPhong + $tienDichVu;
    }
}