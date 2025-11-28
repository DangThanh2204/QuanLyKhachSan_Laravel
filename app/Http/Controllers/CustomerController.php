<?php

namespace App\Http\Controllers;

use App\Models\KhachHang;
use App\Models\TaiKhoan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CustomerController extends Controller
{
    // ============================
    // DANH SÁCH KHÁCH HÀNG
    // ============================
    public function index(Request $request)
    {
        $query = KhachHang::with(['taiKhoan', 'datPhongs']);

        // Tìm kiếm
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('HoTen', 'like', "%{$search}%")
                  ->orWhere('SoDienThoai', 'like', "%{$search}%")
                  ->orWhere('Email', 'like', "%{$search}%")
                  ->orWhere('MaKhachHang', 'like', "%{$search}%")
                  ->orWhereHas('taiKhoan', function($q) use ($search) {
                      $q->where('TenDangNhap', 'like', "%{$search}%");
                  });
            });
        }

        // Lọc theo loại khách hàng
        if ($request->has('type') && $request->type != '') {
            if ($request->type == 'has_account') {
                $query->whereNotNull('MaTaiKhoan');
            } elseif ($request->type == 'no_account') {
                $query->whereNull('MaTaiKhoan');
            }
        }

        $customers = $query->orderBy('created_at', 'desc')->paginate(10);

        return view('admin.customers.index', compact('customers'));
    }

    // ============================
    // FORM THÊM KHÁCH HÀNG
    // ============================
    public function create()
    {
        return view('admin.customers.create');
    }

    // ============================
    // LƯU KHÁCH HÀNG MỚI
    // ============================
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'HoTen' => 'required|string|max:100',
            'SoDienThoai' => 'required|string|max:20|unique:khachhang,SoDienThoai',
            'Email' => 'nullable|email|max:100|unique:khachhang,Email',
            'DiaChi' => 'nullable|string|max:255',
            'create_account' => 'boolean',
            'TenDangNhap' => 'required_if:create_account,true|string|max:50|unique:taikhoan,TenDangNhap',
            'MatKhau' => 'required_if:create_account,true|string|min:6',
        ], [
            'TenDangNhap.required_if' => 'Tên đăng nhập là bắt buộc khi tạo tài khoản',
            'MatKhau.required_if' => 'Mật khẩu là bắt buộc khi tạo tài khoản',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        DB::beginTransaction();
        try {
            // Tạo mã khách hàng mới
            $lastCustomer = KhachHang::orderBy('MaKhachHang', 'desc')->first();
            $maKhachHang = 'KH001';
            if ($lastCustomer) {
                $lastNumber = (int) substr($lastCustomer->MaKhachHang, 2);
                $maKhachHang = 'KH' . str_pad($lastNumber + 1, 3, '0', STR_PAD_LEFT);
            }

            $customerData = [
                'MaKhachHang' => $maKhachHang,
                'HoTen' => $request->HoTen,
                'SoDienThoai' => $request->SoDienThoai,
                'Email' => $request->Email,
                'DiaChi' => $request->DiaChi,
                'DiemTichLuy' => 0
            ];

            // Tạo tài khoản nếu được chọn
            if ($request->create_account) {
                $maTaiKhoan = 'TK' . time() . Str::random(4);
                
                $taiKhoan = TaiKhoan::create([
                    'MaTaiKhoan' => $maTaiKhoan,
                    'TenDangNhap' => $request->TenDangNhap,
                    'MatKhau' => bcrypt($request->MatKhau),
                    'Email' => $request->Email,
                    'HoTen' => $request->HoTen,
                    'SoDienThoai' => $request->SoDienThoai,
                    'VaiTro' => 'KhachHang'
                ]);

                $customerData['MaTaiKhoan'] = $maTaiKhoan;
            }

            KhachHang::create($customerData);

            DB::commit();

            return redirect()->route('admin.customers.index')
                ->with('success', 'Thêm khách hàng thành công!');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Có lỗi xảy ra: ' . $e->getMessage())
                ->withInput();
        }
    }

    // ============================
    // HIỂN THỊ CHI TIẾT KHÁCH HÀNG
    // ============================
    public function show(KhachHang $customer)
    {
        $customer->load([
            'datPhongs.phong', 
            'datPhongs.datDichVu.dichVu',
            'datPhongs.thanhToan',
            'danhGia.phong',
            'yeuThich.phong',
            'hoaDons',
            'taiKhoan'
        ]);

        // Thống kê
        $stats = [
            'tong_dat_phong' => $customer->datPhongs->count(),
            'tong_chi_tieu' => $customer->hoaDons->sum('TongTien'),
            'trung_binh_danh_gia' => $customer->danhGia->avg('Diem') ?? 0,
            'so_phong_yeu_thich' => $customer->yeuThich->count(),
        ];

        return view('admin.customers.show', compact('customer', 'stats'));
    }

    // ============================
    // FORM CHỈNH SỬA KHÁCH HÀNG
    // ============================
    public function edit(KhachHang $customer)
    {
        return view('admin.customers.edit', compact('customer'));
    }

    // ============================
    // CẬP NHẬT KHÁCH HÀNG
    // ============================
    public function update(Request $request, KhachHang $customer)
    {
        $validator = Validator::make($request->all(), [
            'HoTen' => 'required|string|max:100',
            'SoDienThoai' => 'required|string|max:20|unique:khachhang,SoDienThoai,' . $customer->MaKhachHang . ',MaKhachHang',
            'Email' => 'nullable|email|max:100|unique:khachhang,Email,' . $customer->MaKhachHang . ',MaKhachHang',
            'DiaChi' => 'nullable|string|max:255',
            'DiemTichLuy' => 'required|integer|min:0',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $customer->update($request->all());

        // Cập nhật thông tin tài khoản nếu có
        if ($customer->taiKhoan) {
            $customer->taiKhoan->update([
                'HoTen' => $request->HoTen,
                'SoDienThoai' => $request->SoDienThoai,
                'Email' => $request->Email,
            ]);
        }

        return redirect()->route('admin.customers.index')
            ->with('success', 'Cập nhật thông tin khách hàng thành công!');
    }

    // ============================
    // XÓA KHÁCH HÀNG
    // ============================
    public function destroy(KhachHang $customer)
    {
        DB::beginTransaction();
        try {
            // Kiểm tra xem khách hàng có đơn đặt phòng hay không
            if ($customer->datPhongs()->count() > 0) {
                return redirect()->back()
                    ->with('error', 'Không thể xóa khách hàng vì đã có đơn đặt phòng!');
            }

            // Xóa các đánh giá và yêu thích
            $customer->danhGia()->delete();
            $customer->yeuThich()->delete();

            // Xóa tài khoản nếu có
            if ($customer->taiKhoan) {
                $customer->taiKhoan->delete();
            }

            $customer->delete();

            DB::commit();

            return redirect()->route('admin.customers.index')
                ->with('success', 'Xóa khách hàng thành công!');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Có lỗi xảy ra khi xóa khách hàng: ' . $e->getMessage());
        }
    }

    // ============================
    // TÌM KIẾM KHÁCH HÀNG (AJAX)
    // ============================
    public function search(Request $request)
    {
        $search = $request->get('q');
        
        $customers = KhachHang::where('HoTen', 'like', "%{$search}%")
            ->orWhere('SoDienThoai', 'like', "%{$search}%")
            ->orWhere('Email', 'like', "%{$search}%")
            ->orWhere('MaKhachHang', 'like', "%{$search}%")
            ->limit(10)
            ->get();

        return response()->json($customers);
    }
}