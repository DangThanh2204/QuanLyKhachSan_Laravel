<?php

namespace App\Http\Controllers;

use App\Models\Phong;
use App\Models\DatPhong;
use App\Models\ThanhToan;
use App\Models\HoaDon;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        // Tổng số phòng
        $totalRooms = Phong::count();
        
        // Số phòng trống
        $availableRooms = Phong::where('TrangThai', 'Trong')->count();
        
        // Đặt phòng hôm nay
        $todayBookings = DatPhong::whereDate('NgayDat', Carbon::today())->count();
        
        // Doanh thu tháng hiện tại
        $currentMonth = Carbon::now()->month;
        $currentYear = Carbon::now()->year;
        
        $monthlyRevenue = HoaDon::whereYear('NgayXuat', $currentYear)
            ->whereMonth('NgayXuat', $currentMonth)
            ->sum('TongTien');
        
        // Thống kê trạng thái phòng
        $roomStatusCounts = Phong::select('TrangThai')
            ->selectRaw('COUNT(*) as count')
            ->groupBy('TrangThai')
            ->pluck('count', 'TrangThai')
            ->toArray();
        
        // Đặt phòng mới nhất (5 bản ghi)
        $recentBookings = DatPhong::with(['khachHang', 'phong'])
            ->orderBy('NgayDat', 'desc')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalRooms',
            'availableRooms',
            'todayBookings',
            'monthlyRevenue',
            'roomStatusCounts',
            'recentBookings'
        ));
    }
}