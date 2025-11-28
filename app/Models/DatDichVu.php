<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DatDichVu extends Model
{
    use HasFactory;

    protected $table = 'DatDichVu';
    protected $primaryKey = 'MaDatDichVu';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'MaDatDichVu',
        'MaDatPhong',
        'MaDichVu',
        'SoLuong',
        'TongTien'
    ];

    // Quan hệ với DatPhong
    public function datPhong()
    {
        return $this->belongsTo(DatPhong::class, 'MaDatPhong', 'MaDatPhong');
    }

    // Quan hệ với DichVu
    public function dichVu()
    {
        return $this->belongsTo(DichVu::class, 'MaDichVu', 'MaDichVu');
    }
}