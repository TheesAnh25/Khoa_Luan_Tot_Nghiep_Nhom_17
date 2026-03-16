<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\YeuThich;

class YeuThichController extends Controller
{

    // CREATE
    public function store(Request $request)
    {
        $yeuThich = YeuThich::create($request->all());

        return response()->json($yeuThich, 201);
    }


    // READ theo ID
    public function show($id)
    {
        $yeuThich = YeuThich::find($id);

        if (!$yeuThich) {
            return response()->json([
                'message' => 'Không tìm thấy'
            ], 404);
        }

        return response()->json($yeuThich);
    }


    // UPDATE theo ID
    public function update(Request $request, $id)
    {
        $yeuThich = YeuThich::find($id);

        if (!$yeuThich) {
            return response()->json([
                'message' => 'Không tìm thấy'
            ], 404);
        }

        $yeuThich->update($request->all());

        return response()->json($yeuThich);
    }


    // DELETE theo ID
    public function destroy($id)
    {
        $yeuThich = YeuThich::find($id);

        if (!$yeuThich) {
            return response()->json([
                'message' => 'Không tìm thấy'
            ], 404);
        }

        $yeuThich->delete();

        return response()->json([
            'message' => 'Đã xoá thành công'
        ]);
    }

}