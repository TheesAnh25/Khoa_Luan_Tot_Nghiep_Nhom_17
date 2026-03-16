<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AdminController;
use App\Http\Controllers\KhachHangController;
use App\Http\Controllers\YeuThichController;
    use App\Http\Controllers\NgayLichTrinhController;
    use App\Http\Controllers\KeHoachDuLichController;
// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

// Public routes
Route::post('/admin/login', [AdminController::class, 'login']);
Route::post('/khach-hang/register', [KhachHangController::class, 'register']);
Route::post('/khach-hang/login', [KhachHangController::class, 'login']);

// Admin routes
// Route::middleware(['auth:sanctum'])->group(function () {
    // Route::post('/admin/login', [AdminController::class, 'login']);
    Route::delete('/admin/{id}', [AdminController::class, 'delete']); //
    Route::get('/admin/{id}', [AdminController::class, 'show']);//
    Route::get('/admins', [AdminController::class, 'index']);//
    Route::put('/admins', [AdminController::class, 'updateAll']);
    Route::get('/admins/search', [AdminController::class, 'search']);
    Route::put('/admin/password', [AdminController::class, 'changePassword']);
    Route::post('/admin/store', [AdminController::class, 'store']);
    Route::put('/admin/{id}', [AdminController::class, 'update']);
    Route::patch('/admin/{id}/status', [AdminController::class, 'changeStatus']);
// }
// );

// // Routes cho khách hàng
// Route::middleware('auth:sanctum')->group(function () {
    Route::get('/khach-hang/profile', [KhachHangController::class, 'profile']);
    Route::put('/khach-hang/profile', [KhachHangController::class, 'updateProfile']);
    Route::put('/khach-hang/change-password', [KhachHangController::class, 'changePassword']);
    Route::put('/khach-hang/{maKhachHang}/profile', [KhachHangController::class, 'updateProfile']);
    Route::put('/khach-hang/{maKhachHang}/change-password', [KhachHangController::class,'changePassword']);
   

    Route::post('/yeu-thich', [YeuThichController::class, 'store']);
    Route::get('/yeu-thich/{id}', [YeuThichController::class, 'show']);
    Route::put('/yeu-thich/{id}', [YeuThichController::class, 'update']);
    Route::delete('/yeu-thich/{id}', [YeuThichController::class, 'destroy']);

Route::apiResource('ngay-lich-trinh', NgayLichTrinhController::class);

Route::apiResource('ke-hoach-du-lich', KeHoachDuLichController::class);
// });
