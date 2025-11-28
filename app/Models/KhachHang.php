<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KhachHang extends Model
{
    use HasFactory;

    protected $table = 'khachhang';
    protected $primaryKey = 'MaKhachHang';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = true;

    protected $fillable = [
        'MaKhachHang',
        'HoTen',
        'SoDienThoai',
        'Email',
        'DiaChi',
        'DiemTichLuy',
        'MaTaiKhoan'
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Quan hệ với DatPhong
    public function datPhongs()
    {
        return $this->hasMany(DatPhong::class, 'MaKhachHang', 'MaKhachHang');
    }

    // Quan hệ với TaiKhoan
    public function taiKhoan()
    {
        return $this->belongsTo(TaiKhoan::class, 'MaTaiKhoan', 'MaTaiKhoan');
    }

    // Quan hệ với DanhGia
    public function danhGia()
    {
        return $this->hasMany(DanhGia::class, 'MaKhachHang', 'MaKhachHang');
    }

    // Quan hệ với YeuThich
    public function yeuThich()
    {
        return $this->hasMany(YeuThich::class, 'MaKhachHang', 'MaKhachHang');
    }

    // Quan hệ với HoaDon
    public function hoaDons()
    {
        return $this->hasMany(HoaDon::class, 'MaKhachHang', 'MaKhachHang');
    }

    // Accessor để lấy tên đăng nhập từ tài khoản
    public function getTenDangNhapAttribute()
    {
        return $this->taiKhoan ? $this->taiKhoan->TenDangNhap : 'N/A';
    }

    // Scope tìm kiếm
    public function scopeSearch($query, $search)
    {
        return $query->where(function($q) use ($search) {
            $q->where('HoTen', 'like', "%{$search}%")
              ->orWhere('SoDienThoai', 'like', "%{$search}%")
              ->orWhere('Email', 'like', "%{$search}%")
              ->orWhere('MaKhachHang', 'like', "%{$search}%");
        });
    }

    // Kiểm tra khách hàng có đặt phòng không
    public function hasBookings()
    {
        return $this->datPhongs()->count() > 0;
    }

    // Tính tổng tiền đã chi
    public function getTongChiTieuAttribute()
    {
        return $this->hoaDons()->sum('TongTien');
    }

    // Lấy số lần đặt phòng
    public function getSoLanDatPhongAttribute()
    {
        return $this->datPhongs()->count();
    }
}