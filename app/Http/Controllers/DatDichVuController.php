<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DatDichVu;
use App\Models\DichVu;
use Illuminate\Support\Str;

class DatDichVuController extends Controller
{
    // Hiển thị form đặt dịch vụ
    public function create($maDatPhong)
    {
        $dichvus = DichVu::all();
        return view('datdichvu.create', compact('dichvus', 'maDatPhong'));
    }

    // Lưu đơn đặt dịch vụ
    public function store(Request $request, $maDatPhong)
    {
        $request->validate([
            'MaDichVu' => 'required',
            'SoLuong' => 'required|integer|min:1',
        ]);

        $dichVu = DichVu::findOrFail($request->MaDichVu);
        $tongTien = $dichVu->Gia * $request->SoLuong;

        DatDichVu::create([
            'MaDatDichVu' => 'DDV' . Str::random(5),
            'MaDatPhong' => $maDatPhong,
            'MaDichVu'   => $request->MaDichVu,
            'SoLuong'    => $request->SoLuong,
            'TongTien'   => $tongTien,
        ]);

        return redirect()->back()->with('success', 'Đặt dịch vụ thành công!');
    }
}
