<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Phong extends Model
{
    use HasFactory;

    protected $table = 'Phong';
    protected $primaryKey = 'MaPhong';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = true;

    protected $fillable = [
        'MaPhong',
        'LoaiPhong',
        'Gia',
        'TrangThai',
        'AnhPhong'
    ];

    // Quan hệ với DatPhong
    public function datPhong()
    {
        return $this->hasMany(DatPhong::class, 'MaPhong', 'MaPhong');
    }

    // Kiểm tra phòng có trống trong khoảng thời gian không
    public function isAvailable($ngayDen, $ngayDi, $ignoreBookingId = null)
	{
		$ngayDen = Carbon::parse($ngayDen);
		$ngayDi = Carbon::parse($ngayDi);

		// Kiểm tra các đặt phòng (Đã đặt hoặc Đang sử dụng) có trùng ngày không
		$conflictingBookings = $this->datPhongs()
			->whereIn('TrangThai', ['DaDat', 'DaCheckIn']) // <- thêm DaDat vào đây
			->where(function($query) use ($ngayDen, $ngayDi) {
				$query->whereBetween('NgayDen', [$ngayDen, $ngayDi])
					  ->orWhereBetween('NgayDi', [$ngayDen, $ngayDi])
					  ->orWhere(function($q) use ($ngayDen, $ngayDi) {
						  $q->where('NgayDen', '<=', $ngayDen)
							->where('NgayDi', '>=', $ngayDi);
					  });
			});

		if ($ignoreBookingId) {
			$conflictingBookings->where('MaDatPhong', '!=', $ignoreBookingId);
		}

		return $conflictingBookings->count() === 0;
	}


    // Lấy trạng thái hiển thị (dùng cho giao diện)
    public function getDisplayStatusAttribute()
    {
        // Nếu có khách đang ở (DaCheckIn) thì hiển thị "Đang sử dụng"
        $dangSuDung = $this->datPhongs()
            ->where('TrangThai', 'DaCheckIn')
            ->where('NgayDen', '<=', now())
            ->where('NgayDi', '>=', now())
            ->exists();

        if ($dangSuDung) {
            return 'DangSuDung';
        }

        return $this->TrangThai;
    }
}