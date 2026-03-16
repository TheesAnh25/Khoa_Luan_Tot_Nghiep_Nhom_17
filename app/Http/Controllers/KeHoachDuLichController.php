<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\KeHoachDuLich;

class KeHoachDuLichController extends Controller
{
    // GET: danh sách
    public function index()
    {
        return KeHoachDuLich::all();
    }

    // GET: chi tiết
    public function show($id)
    {
        return KeHoachDuLich::findOrFail($id);
    }

    // POST: tạo mới
    public function store(Request $request)
    {
        $data = $request->validate([
            'nguoi_dung_id' => 'required|integer',
            'dia_diem_id' => 'required|integer',
            'ngay_bat_dau' => 'required|date',
            'ngay_ket_thuc' => 'required|date',
            'ngan_sach' => 'required|numeric',
            'so_nguoi' => 'required|integer',
            'loai_khach_san' => 'required|string',
            'trang_thai' => 'required|in:ban_nhap,da_xac_nhan,hoan_thanh,da_huy',
            'duoc_ai_tao' => 'required|boolean'
        ]);

        $data['ngay_tao'] = now();

        return KeHoachDuLich::create($data);
    }

    // PUT/PATCH: cập nhật
    public function update(Request $request, $id)
    {
        $keHoach = KeHoachDuLich::findOrFail($id);

        $data = $request->validate([
            'nguoi_dung_id' => 'integer',
            'dia_diem_id' => 'integer',
            'ngay_bat_dau' => 'date',
            'ngay_ket_thuc' => 'date',
            'ngan_sach' => 'numeric',
            'so_nguoi' => 'integer',
            'loai_khach_san' => 'string',
            'trang_thai' => 'in:ban_nhap,da_xac_nhan,hoan_thanh,da_huy',
            'duoc_ai_tao' => 'boolean'
        ]);

        $keHoach->update($data);

        return $keHoach;
    }

    // DELETE: xoá
    public function destroy($id)
    {
        $keHoach = KeHoachDuLich::findOrFail($id);
        $keHoach->delete();

        return response()->json([
            'message' => 'Xoá thành công'
        ]);
    }
}