<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use App\Models\KhachHang;
use App\Models\DatPhong;

class TaiKhoan extends Authenticatable
{
    use HasFactory;

    protected $table = 'taikhoan';
    protected $primaryKey = 'MaTaiKhoan';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'MaTaiKhoan',
        'TenDangNhap',
        'MatKhau',
        'Email',
        'HoTen',
        'SoDienThoai',
        'Avatar',
        'VaiTro',
        'NgayTao'
    ];

    protected $hidden = [
        'MatKhau',
    ];

    protected $casts = [
        'NgayTao' => 'datetime',
    ];

    public function getAuthPassword()
    {
        return $this->MatKhau;
    }

    // Accessor cho avatar URL
    public function getAvatarUrlAttribute()
    {
        if ($this->Avatar) {
            return asset('storage/' . $this->Avatar);
        }
        return asset('images/default-avatar.png'); // Ảnh mặc định
    }

    // Quan hệ 1-1 với KhachHang
    public function khachHang()
    {
        return $this->hasOne(KhachHang::class, 'MaTaiKhoan', 'MaTaiKhoan');
    }

    // Scope để lọc nhân viên
    public function scopeNhanVien($query)
    {
        return $query->where('VaiTro', 'NhanVien');
    }

    public function scopeAdmin($query)
    {
        return $query->where('VaiTro', 'Admin');
    }

    public function scopeKhachHang($query)
    {
        return $query->where('VaiTro', 'KhachHang');
    }

    public function khachHangInfo()
    {
        return $this->hasOne(KhachHang::class, 'MaTaiKhoan', 'MaTaiKhoan');
    }
}