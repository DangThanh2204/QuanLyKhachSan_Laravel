<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class YeuThich extends Model
{
    use HasFactory;

    protected $table = 'yeuthich';
    protected $primaryKey = 'MaYeuThich';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'MaYeuThich',
        'MaKhachHang',
        'MaPhong',
        'NgayThem'
    ];

    protected $casts = [
        'NgayThem' => 'datetime'
    ];

    /**
     * The attributes that should be mutated to dates.
     *
     * @var array
     */
    protected $dates = [
        'NgayThem'
    ];

    // ============================
    // QUAN HỆ
    // ============================

    /**
     * Quan hệ với KhachHang
     */
    public function khachHang()
    {
        return $this->belongsTo(KhachHang::class, 'MaKhachHang', 'MaKhachHang');
    }

    /**
     * Quan hệ với Phong
     */
    public function phong()
    {
        return $this->belongsTo(Phong::class, 'MaPhong', 'MaPhong');
    }

    // ============================
    // SCOPES
    // ============================

    /**
     * Scope lọc theo khách hàng
     */
    public function scopeTheoKhachHang($query, $maKhachHang)
    {
        return $query->where('MaKhachHang', $maKhachHang);
    }

    /**
     * Scope lọc theo phòng
     */
    public function scopeTheoPhong($query, $maPhong)
    {
        return $query->where('MaPhong', $maPhong);
    }

    /**
     * Scope lọc theo khoảng thời gian
     */
    public function scopeTrongKhoangThoiGian($query, $tuNgay, $denNgay)
    {
        return $query->whereBetween('NgayThem', [$tuNgay, $denNgay]);
    }

    /**
     * Scope sắp xếp theo ngày thêm mới nhất
     */
    public function scopeMoiNhat($query)
    {
        return $query->orderBy('NgayThem', 'desc');
    }

    // ============================
    // ACCESSORS & MUTATORS
    // ============================

    /**
     * Accessor cho tên khách hàng
     */
    public function getTenKhachHangAttribute()
    {
        return $this->khachHang ? $this->khachHang->HoTen : 'N/A';
    }

    /**
     * Accessor cho tên phòng
     */
    public function getTenPhongAttribute()
    {
        return $this->phong ? $this->phong->MaPhong : 'N/A';
    }

    /**
     * Accessor cho loại phòng
     */
    public function getLoaiPhongAttribute()
    {
        return $this->phong ? $this->phong->LoaiPhong : 'N/A';
    }

    /**
     * Accessor cho giá phòng
     */
    public function getGiaPhongAttribute()
    {
        return $this->phong ? $this->phong->Gia : 0;
    }

    /**
     * Accessor cho ảnh phòng
     */
    public function getAnhPhongAttribute()
    {
        return $this->phong ? $this->phong->AnhPhong : null;
    }

    /**
     * Accessor cho ngày thêm định dạng Việt Nam
     */
    public function getNgayThemVnAttribute()
    {
        return $this->NgayThem ? $this->NgayThem->format('d/m/Y H:i') : 'N/A';
    }

    /**
     * Accessor cho thời gian đã trôi qua
     */
    public function getThoiGianDaQuaAttribute()
    {
        if (!$this->NgayThem) {
            return 'Không xác định';
        }

        $now = now();
        $diff = $this->NgayThem->diff($now);

        if ($diff->y > 0) {
            return $diff->y . ' năm trước';
        } elseif ($diff->m > 0) {
            return $diff->m . ' tháng trước';
        } elseif ($diff->d > 0) {
            return $diff->d . ' ngày trước';
        } elseif ($diff->h > 0) {
            return $diff->h . ' giờ trước';
        } elseif ($diff->i > 0) {
            return $diff->i . ' phút trước';
        } else {
            return 'Vừa xong';
        }
    }

    // ============================
    // PHƯƠNG THỨC TÙY CHỈNH
    // ============================

    /**
     * Kiểm tra xem khách hàng đã yêu thích phòng này chưa
     */
    public static function daYeuThich($maKhachHang, $maPhong)
    {
        return self::theoKhachHang($maKhachHang)
            ->theoPhong($maPhong)
            ->exists();
    }

    /**
     * Thêm vào danh sách yêu thích
     */
    public static function themYeuThich($maKhachHang, $maPhong)
    {
        // Kiểm tra đã tồn tại chưa
        if (self::daYeuThich($maKhachHang, $maPhong)) {
            return false;
        }

        $maYeuThich = self::taoMaYeuThichMoi();

        return self::create([
            'MaYeuThich' => $maYeuThich,
            'MaKhachHang' => $maKhachHang,
            'MaPhong' => $maPhong,
            'NgayThem' => now(),
        ]);
    }

    /**
     * Xóa khỏi danh sách yêu thích
     */
    public static function xoaYeuThich($maKhachHang, $maPhong)
    {
        return self::theoKhachHang($maKhachHang)
            ->theoPhong($maPhong)
            ->delete();
    }

    /**
     * Lấy danh sách phòng yêu thích của khách hàng
     */
    public static function layPhongYeuThich($maKhachHang, $limit = null)
    {
        $query = self::with('phong')
            ->theoKhachHang($maKhachHang)
            ->moiNhat();

        if ($limit) {
            $query->limit($limit);
        }

        return $query->get();
    }

    /**
     * Đếm số lượt yêu thích của một phòng
     */
    public static function demYeuThichTheoPhong($maPhong)
    {
        return self::theoPhong($maPhong)->count();
    }

    /**
     * Đếm số phòng yêu thích của khách hàng
     */
    public static function demYeuThichTheoKhachHang($maKhachHang)
    {
        return self::theoKhachHang($maKhachHang)->count();
    }

    // ============================
    // PHƯƠNG THỨC TĨNH
    // ============================

    /**
     * Tạo mã yêu thích mới
     */
    public static function taoMaYeuThichMoi()
    {
        $lastFavorite = self::orderBy('MaYeuThich', 'desc')->first();
        $maYeuThich = 'YT001';
        
        if ($lastFavorite) {
            $lastNumber = (int) substr($lastFavorite->MaYeuThich, 2);
            $maYeuThich = 'YT' . str_pad($lastNumber + 1, 3, '0', STR_PAD_LEFT);
        }
        
        return $maYeuThich;
    }

    /**
     * Lấy phòng được yêu thích nhiều nhất
     */
    public static function phongYeuThichNhieuNhat($limit = 5)
    {
        return self::selectRaw('MaPhong, COUNT(*) as so_luong')
            ->groupBy('MaPhong')
            ->orderBy('so_luong', 'desc')
            ->limit($limit)
            ->get()
            ->load('phong');
    }

    /**
     * Thống kê yêu thích
     */
    public static function thongKe()
    {
        return [
            'tong_yeu_thich' => self::count(),
            'khach_hang_co_yeu_thich' => self::distinct('MaKhachHang')->count('MaKhachHang'),
            'phong_duoc_yeu_thich' => self::distinct('MaPhong')->count('MaPhong'),
            'trung_binh_yeu_thich_moi_khach' => round(self::count() / max(1, self::distinct('MaKhachHang')->count('MaKhachHang')), 1),
        ];
    }

    /**
     * Thống kê yêu thích theo tháng
     */
    public static function thongKeTheoThang($thang = null, $nam = null)
    {
        $query = self::query();
        
        if ($thang && $nam) {
            $query->whereYear('NgayThem', $nam)
                  ->whereMonth('NgayThem', $thang);
        } elseif ($nam) {
            $query->whereYear('NgayThem', $nam);
        }

        return $query->count();
    }
}