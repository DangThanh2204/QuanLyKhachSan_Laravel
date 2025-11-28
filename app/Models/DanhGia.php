<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DanhGia extends Model
{
    use HasFactory;

    protected $table = 'danhgia';
    protected $primaryKey = 'MaDanhGia';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'MaDanhGia',
        'MaKhachHang',
        'MaPhong',
        'MaDatPhong',
        'Diem',
        'NoiDung',
        'NgayDanhGia',
        'NoiDungPhanHoi', // THÊM
        'NgayPhanHoi',    // THÊM
        'TrangThai'       // THÊM: Cho phép ẩn/hiện đánh giá
    ];

    public function khachHang()
    {
        return $this->belongsTo(KhachHang::class, 'MaKhachHang', 'MaKhachHang');
    }

    public function phong()
    {
        return $this->belongsTo(Phong::class, 'MaPhong', 'MaPhong');
    }

    public function datPhong()
    {
        return $this->belongsTo(DatPhong::class, 'MaDatPhong', 'MaDatPhong');
    }

    // Scope cho các trạng thái
    public function scopeDaPhanHoi($query)
    {
        return $query->whereNotNull('NoiDungPhanHoi');
    }

    public function scopeChuaPhanHoi($query)
    {
        return $query->whereNull('NoiDungPhanHoi');
    }

    public function scopeDiemCao($query, $minScore = 4)
    {
        return $query->where('Diem', '>=', $minScore);
    }

    public function scopeDiemThap($query, $maxScore = 2)
    {
        return $query->where('Diem', '<=', $maxScore);
    }
}