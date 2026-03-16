<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\NgayLichTrinh;

class NgayLichTrinhController extends Controller
{
    // Lấy danh sách
    public function index()
    {
        return NgayLichTrinh::all();
    }

    // Chi tiết
    public function show($id)
    {
        return NgayLichTrinh::findOrFail($id);
    }

    // Tạo mới
    public function store(Request $request)
    {
        $data = $request->validate([
            'ke_hoach_id' => 'required|integer',
            'so_ngay' => 'required|integer',
            'ngay' => 'required|date'
        ]);

        return NgayLichTrinh::create($data);
    }

    // Cập nhật
    public function update(Request $request, $id)
    {
        $lichTrinh = NgayLichTrinh::findOrFail($id);

        $data = $request->validate([
            'ke_hoach_id' => 'integer',
            'so_ngay' => 'integer',
            'ngay' => 'date'
        ]);

        $lichTrinh->update($data);

        return $lichTrinh;
    }

    // Xoá
    public function destroy($id)
    {
        $lichTrinh = NgayLichTrinh::findOrFail($id);
        $lichTrinh->delete();

        return response()->json([
            'message' => 'Xóa thành công'
        ]);
    }
}