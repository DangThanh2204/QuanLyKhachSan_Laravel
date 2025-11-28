<?php

namespace App\Http\Controllers;

use App\Models\DatPhong;
use App\Models\KhachHang;
use App\Models\Phong;
use App\Models\DichVu;
use App\Models\DatDichVu;
use App\Models\ThanhToan;
use App\Models\HoaDon;
use Illuminate\Http\Request;
use Carbon\Carbon;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = DatPhong::with(['khachHang', 'phong', 'datDichVu.dichVu'])->get();
        return view('admin.bookings.index', compact('bookings'));
    }

    public function create()
    {
        // Lấy tất cả phòng (không lọc theo trạng thái vì cho phép đặt chồng lấn)
        $rooms = Phong::all();
        $services = DichVu::all();
        return view('admin.bookings.create', compact('rooms', 'services'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'SoDienThoai' => 'required',
            'HoTen' => 'required',
            'MaPhong' => 'required',
            'NgayDen' => 'required|date',
            'NgayDi' => 'required|date|after:NgayDen',
        ]);

        // Kiểm tra phòng có trống không
        $phong = Phong::findOrFail($request->MaPhong);
        if (!$phong->isAvailable($request->NgayDen, $request->NgayDi)) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Phòng này đang có khách ở trong khoảng thời gian đã chọn. Vui lòng chọn ngày khác.');
        }

        // Tìm hoặc tạo khách hàng
        $customer = KhachHang::where('SoDienThoai', $request->SoDienThoai)->first();
        
        if (!$customer) {
            $customer = KhachHang::create([
                'MaKhachHang' => 'KH' . time(),
                'HoTen' => $request->HoTen,
                'SoDienThoai' => $request->SoDienThoai,
                'Email' => $request->Email,
                'DiaChi' => $request->DiaChi,
                'DiemTichLuy' => 0,
            ]);
        } else {
            // Cập nhật thông tin khách hàng nếu có thay đổi
            $customer->update([
                'HoTen' => $request->HoTen,
                'Email' => $request->Email,
                'DiaChi' => $request->DiaChi,
            ]);
        }

        // Tạo đặt phòng
        $booking = DatPhong::create([
            'MaDatPhong' => 'DP' . time(),
            'MaKhachHang' => $customer->MaKhachHang,
            'MaPhong' => $request->MaPhong,
            'NgayDat' => now()->format('Y-m-d'),
            'NgayDen' => $request->NgayDen,
            'NgayDi' => $request->NgayDi,
            'TrangThai' => 'DaDat'
        ]);

        // Thêm dịch vụ nếu có
        if ($request->has('dich_vu')) {
            foreach ($request->dich_vu as $maDichVu => $soLuong) {
                if ($soLuong > 0) {
                    $dichVu = DichVu::find($maDichVu);
                    DatDichVu::create([
                        'MaDatDichVu' => 'DDV' . time() . $maDichVu,
                        'MaDatPhong' => $booking->MaDatPhong,
                        'MaDichVu' => $maDichVu,
                        'SoLuong' => $soLuong,
                        'TongTien' => $dichVu->Gia * $soLuong
                    ]);
                }
            }
        }

        return redirect()->route('admin.bookings.index')->with('success', 'Đặt phòng thành công!');
    }

    public function edit($id)
    {
        $booking = DatPhong::with(['khachHang', 'phong', 'datDichVu.dichVu'])->findOrFail($id);
        // Lấy tất cả phòng
        $rooms = Phong::all();
        $services = DichVu::all();
        
        return view('admin.bookings.edit', compact('booking', 'rooms', 'services'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'HoTen' => 'required',
            'SoDienThoai' => 'required',
            'MaPhong' => 'required',
            'NgayDen' => 'required|date',
            'NgayDi' => 'required|date|after:NgayDen',
        ]);

        $booking = DatPhong::findOrFail($id);

        // Kiểm tra phòng có trống không (bỏ qua booking hiện tại)
        $phong = Phong::findOrFail($request->MaPhong);
        if (!$phong->isAvailable($request->NgayDen, $request->NgayDi, $booking->MaDatPhong)) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Phòng này đang có khách ở trong khoảng thời gian đã chọn. Vui lòng chọn ngày khác.');
        }

        // Cập nhật thông tin khách hàng
        $customer = $booking->khachHang;
        $customer->update([
            'HoTen' => $request->HoTen,
            'SoDienThoai' => $request->SoDienThoai,
            'Email' => $request->Email,
            'DiaChi' => $request->DiaChi,
        ]);

        // Cập nhật đặt phòng
        $booking->update([
            'MaPhong' => $request->MaPhong,
            'NgayDen' => $request->NgayDen,
            'NgayDi' => $request->NgayDi,
        ]);

        // Xóa dịch vụ cũ và thêm mới
        DatDichVu::where('MaDatPhong', $booking->MaDatPhong)->delete();
        
        if ($request->has('dich_vu')) {
            foreach ($request->dich_vu as $maDichVu => $soLuong) {
                if ($soLuong > 0) {
                    $dichVu = DichVu::find($maDichVu);
                    DatDichVu::create([
                        'MaDatDichVu' => 'DDV' . time() . $maDichVu,
                        'MaDatPhong' => $booking->MaDatPhong,
                        'MaDichVu' => $maDichVu,
                        'SoLuong' => $soLuong,
                        'TongTien' => $dichVu->Gia * $soLuong
                    ]);
                }
            }
        }

        return redirect()->route('admin.bookings.index')->with('success', 'Cập nhật đặt phòng thành công!');
    }

    public function searchCustomer(Request $request)
    {
        $phone = $request->input('phone');
        $customer = KhachHang::where('SoDienThoai', $phone)->first();

        if ($customer) {
            return response()->json([
                'success' => true,
                'customer' => $customer
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Không tìm thấy khách hàng'
        ]);
    }

    public function checkin($id)
    {
        $booking = DatPhong::findOrFail($id);
        $booking->update(['TrangThai' => 'DaCheckIn']);
        // KHÔNG cập nhật trạng thái phòng ở đây nữa

        return redirect()->back()->with('success', 'Check-in thành công!');
    }

    public function checkout($id)
	{
		$booking = Booking::with('thanhToan')->findOrFail($id);

		if (!$booking->thanhToan) {
			return redirect()->back()->with('error', 'Vui lòng thanh toán trước khi Check-out!');
		}

		$booking->TrangThai = 'DaCheckOut';
		$booking->save();

		return redirect()->route('admin.bookings.index')->with('success', 'Check-out thành công!');
	}


    public function destroy($id)
    {
        $booking = DatPhong::findOrFail($id);
        
        // Xóa dịch vụ đã đặt
        DatDichVu::where('MaDatPhong', $booking->MaDatPhong)->delete();
        
        $booking->delete();

        return redirect()->route('admin.bookings.index')->with('success', 'Xóa đặt phòng thành công!');
    }

    public function showPaymentForm($id)
    {
        $booking = DatPhong::with(['khachHang', 'phong', 'datDichVu.dichVu'])->findOrFail($id);
        $totalAmount = $booking->tinhTongTien();
        
        return view('admin.bookings.payment', compact('booking', 'totalAmount'));
    }

    public function processPayment(Request $request, $id)
    {
        $request->validate([
            'SoTien' => 'required|numeric|min:0',
            'PhuongThuc' => 'required|in:TienMat,The,ViDienTu',
        ]);

        $booking = DatPhong::findOrFail($id);
        
        // Tạo thanh toán
        $payment = ThanhToan::create([
            'MaThanhToan' => 'TT' . time(),
            'MaDatPhong' => $booking->MaDatPhong,
            'SoTien' => $request->SoTien,
            'PhuongThuc' => $request->PhuongThuc,
            'NgayThanhToan' => now(),
        ]);

        // Tạo hóa đơn
        $invoice = HoaDon::create([
            'MaHoaDon' => 'HD' . time(),
            'MaThanhToan' => $payment->MaThanhToan,
            'MaKhachHang' => $booking->MaKhachHang,
            'TongTien' => $request->SoTien,
            'NgayXuat' => now(),
        ]);

        // Nếu thanh toán đủ thì chuyển sang trạng thái đã thanh toán
        if ($request->SoTien >= $booking->tinhTongTien()) {
            $booking->update(['TrangThai' => 'DaCheckOut']);
        }

        return redirect()->route('admin.bookings.showInvoice', $booking->MaDatPhong)
                     ->with('success', 'Thanh toán thành công!');
    }

    public function showInvoice($bookingId)
    {
        $booking = DatPhong::with(['khachHang', 'phong', 'datDichVu.dichVu', 'thanhToan.hoaDon'])
                           ->findOrFail($bookingId);

        if (!$booking->thanhToan) {
            return redirect()->route('admin.bookings.index')
                           ->with('error', 'Đặt phòng này chưa có thanh toán!');
        }

        $invoice = $booking->thanhToan->hoaDon;

        if (!$invoice) {
            return redirect()->route('admin.bookings.index')
                           ->with('error', 'Không tìm thấy hóa đơn!');
        }

        return view('admin.bookings.invoice', compact('booking', 'invoice'));
    }

    public function printInvoice($invoiceId)
    {
        $invoice = HoaDon::with([
            'thanhToan.datPhong.khachHang',
            'thanhToan.datPhong.phong',
            'thanhToan.datPhong.datDichVu.dichVu'
        ])->findOrFail($invoiceId);

        if (!$invoice->thanhToan || !$invoice->thanhToan->datPhong) {
            return redirect()->back()->with('error', 'Dữ liệu booking hoặc thanh toán không tồn tại!');
        }

        $booking = $invoice->thanhToan->datPhong;

        return view('admin.bookings.print-invoice', compact('booking', 'invoice'));
    }

	public function availableRooms(Request $request)
	{
		$ngayDen = $request->NgayDen;
		$ngayDi  = $request->NgayDi;

		if (!$ngayDen || !$ngayDi || $ngayDi <= $ngayDen) {
			return response()->json([]);
		}

		// Lấy danh sách phòng đã bị đặt trong khoảng này (cả DaDat và DaCheckIn)
		$bookedRooms = DatPhong::where(function ($query) use ($ngayDen, $ngayDi) {
				$query->whereBetween('NgayDen', [$ngayDen, $ngayDi])
					  ->orWhereBetween('NgayDi', [$ngayDen, $ngayDi])
					  ->orWhere(function($q) use ($ngayDen, $ngayDi) {
						  $q->where('NgayDen', '<=', $ngayDen)
							->where('NgayDi', '>=', $ngayDi);
					  });
			})
			->whereIn('TrangThai', ['DaDat', 'DaCheckIn']) // chỉ tính booking còn hiệu lực
			->pluck('MaPhong');

		// Lấy các phòng KHÔNG thuộc danh sách đã đặt
		$rooms = Phong::whereNotIn('MaPhong', $bookedRooms)
					 ->where('TrangThai', '!=', 'BaoTri') // Loại bỏ phòng bảo trì
					 ->get();

		return response()->json($rooms);
	}
}