<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\HotelController;
use App\Http\Controllers\Api\BookingController;
use App\Http\Controllers\Api\AuthController; // ✅ เพิ่มบรรทัดนี้

// ✅ Hotels
// GET ทั้งหมดเปิดได้ (ไม่ต้อง token)
Route::get('/hotels', [HotelController::class, 'index']);
Route::get('/hotels/{id}', [HotelController::class, 'show']);

// ✅ ส่วนอื่น (POST, PUT, DELETE) ต้องใช้ token
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/hotels', [HotelController::class, 'store']);
    Route::put('/hotels/{id}', [HotelController::class, 'update']);
    Route::delete('/hotels/{id}', [HotelController::class, 'destroy']);

    Route::get('/bookings', [BookingController::class, 'index']);
    Route::get('/bookings/{id}', [BookingController::class, 'show']);
    Route::post('/bookings', [BookingController::class, 'store']);
    Route::put('/bookings/{id}', [BookingController::class, 'update']);
    Route::delete('/bookings/{id}', [BookingController::class, 'destroy']);

    // ✅ เพิ่ม Logout ที่นี่ (ต้องใช้ token)
    Route::post('/logout', [AuthController::class, 'logout']);
});

// ✅ เพิ่ม Register / Login (ไม่ต้อง token)
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
