<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DichVu extends Model
{
    use HasFactory;

    protected $table = 'DichVu';
    protected $primaryKey = 'MaDichVu';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'MaDichVu',
        'TenDichVu',
        'Gia',
        'TrangThai',
        'HinhAnh',
        'MoTa'
    ];

    // Quan hệ với DatDichVu
    public function datDichVu()
    {
        return $this->hasMany(DatDichVu::class, 'MaDichVu', 'MaDichVu');
    }

    // Relationship với dịch vụ cha (nếu có)
    public function dichVuCha()
    {
        return $this->belongsTo(DichVu::class, 'MaDichVuCha', 'MaDichVu');
    }

    // Relationship với dịch vụ con (nếu có)
    public function dichVuCon()
    {
        return $this->hasMany(DichVu::class, 'MaDichVuCha', 'MaDichVu');
    }

    // Get URL hình ảnh
    public function getHinhAnhUrl()
    {
        if ($this->HinhAnh) {
            return asset('storage/' . $this->HinhAnh);
        }
        return asset('images/default-service.jpg');
    }
}