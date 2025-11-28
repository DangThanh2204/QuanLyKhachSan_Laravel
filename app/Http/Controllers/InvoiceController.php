<?php

namespace App\Http\Controllers;

use App\Models\HoaDon;
use App\Models\ThanhToan;
use App\Models\KhachHang;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    // Hiển thị danh sách hóa đơn
    public function index(Request $request)
    {
        $query = HoaDon::with(['khachHang', 'thanhToan.datPhong.phong']);

        // Tìm kiếm theo mã hóa đơn, tên khách hàng, mã thanh toán
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('MaHoaDon', 'like', "%{$search}%")
                  ->orWhereHas('khachHang', function ($q) use ($search) {
                      $q->where('HoTen', 'like', "%{$search}%");
                  })
                  ->orWhere('MaThanhToan', 'like', "%{$search}%");
            });
        }

        // Lọc theo ngày
        if ($request->has('start_date') && $request->start_date != '') {
            $query->whereDate('NgayXuat', '>=', $request->start_date);
        }

        if ($request->has('end_date') && $request->end_date != '') {
            $query->whereDate('NgayXuat', '<=', $request->end_date);
        }

        $invoices = $query->orderBy('NgayXuat', 'desc')->paginate(10);

        return view('admin.invoices.index', compact('invoices'));
    }

    // Hiển thị form tạo hóa đơn mới
    public function create()
    {
        $customers = KhachHang::all();
        $payments = ThanhToan::whereDoesntHave('hoaDon')->get(); // Chỉ lấy thanh toán chưa có hóa đơn
        
        return view('admin.invoices.create', compact('customers', 'payments'));
    }

    // Lưu hóa đơn mới
    public function store(Request $request)
    {
        $request->validate([
            'MaThanhToan' => 'required|exists:ThanhToan,MaThanhToan',
            'MaKhachHang' => 'required|exists:KhachHang,MaKhachHang',
            'TongTien' => 'required|numeric|min:0',
            'NgayXuat' => 'required|date'
        ]);

        // Tạo mã hóa đơn tự động
        $latestInvoice = HoaDon::orderBy('MaHoaDon', 'desc')->first();
        $newId = $latestInvoice ? 'HD' . str_pad((int)substr($latestInvoice->MaHoaDon, 2) + 1, 4, '0', STR_PAD_LEFT) : 'HD0001';

        HoaDon::create([
            'MaHoaDon' => $newId,
            'MaThanhToan' => $request->MaThanhToan,
            'MaKhachHang' => $request->MaKhachHang,
            'TongTien' => $request->TongTien,
            'NgayXuat' => $request->NgayXuat
        ]);

        return redirect()->route('admin.invoices.index')
                         ->with('success', 'Hóa đơn đã được tạo thành công!');
    }

    // Hiển thị chi tiết hóa đơn
    public function show(HoaDon $invoice)
    {
        $invoice->load([
            'khachHang',
            'thanhToan.datPhong.phong',
            'thanhToan.datPhong.dichVu.dichVu'
        ]);

        return view('admin.invoices.show', compact('invoice'));
    }

    // In hóa đơn
    public function print(HoaDon $invoice)
    {
        $invoice->load([
            'khachHang',
            'thanhToan.datPhong.phong',
            'thanhToan.datPhong.dichVu.dichVu'
        ]);

        return view('admin.invoices.print', compact('invoice'));
    }

    // Xóa hóa đơn
    public function destroy($id)
    {
        $invoice = HoaDon::findOrFail($id);

        // Xóa hóa đơn trước
        $invoice->delete();

        return redirect()->route('admin.invoices.index')
                         ->with('success', 'Hóa đơn đã xóa thành công!');
    }
}