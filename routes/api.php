<?php
use App\Http\Controllers\AdminDocumentController;
use App\Http\Controllers\MobileAbsenceController;
use App\Http\Controllers\MobileAccountController;
use App\Http\Controllers\MobileAuthController;
use App\Http\Controllers\MobileConvocationController;
use App\Http\Controllers\MobileDocumentController;
use App\Http\Controllers\MobileGradeController;
use App\Http\Controllers\MobileTimetableController;
use Illuminate\Support\Facades\Route;

Route::prefix('mobile')->group(function () {
    Route::post('/login', [MobileAuthController::class, 'login']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/me',     [MobileAuthController::class, 'me']);
        Route::post('/logout', function (\Illuminate\Http\Request $req) {
            $req->user()->currentAccessToken()->delete();
            return response()->json(['success' => true]);
        });

        // Account / Settings
        Route::get('/account',                  [MobileAccountController::class, 'show']);
        Route::post('/account/change-password', [MobileAccountController::class, 'changePassword']);
        Route::post('/account/avatar',          [MobileAccountController::class, 'uploadAvatar']);
        Route::delete('/account/avatar',        [MobileAccountController::class, 'deleteAvatar']);

        // Documents
        Route::get('/documents',               [MobileDocumentController::class, 'index']);
        Route::post('/documents',              [MobileDocumentController::class, 'store']);
        Route::delete('/documents/{id}',       [MobileDocumentController::class, 'destroy']);
        Route::get('/documents/{id}/download', [MobileDocumentController::class, 'download']);

        // Grades
        Route::get('/grades',    [MobileGradeController::class, 'index']);

        // Timetable
        Route::get('/timetable', [MobileTimetableController::class, 'index']);

        // Convocations
        Route::get('/convocations', [MobileConvocationController::class, 'index']);

        // Absences
        Route::get('/absences',               [MobileAbsenceController::class, 'index']);
        Route::post('/absences/{id}/justify', [MobileAbsenceController::class, 'justify']);

        // Chatbot API
        Route::post('/chat', [\App\Http\Controllers\ChatController::class, 'handle']);
    });
});

// ── Admin routes (Sanctum + admin role check) ─────────────────────────────────
Route::prefix('admin')->middleware(['auth:sanctum', 'admin'])->group(function () {
    Route::get('/documents',                   [AdminDocumentController::class, 'index']);
    Route::patch('/documents/{id}/status',     [AdminDocumentController::class, 'updateStatus']);
    Route::patch('/documents/{id}/ready',      [AdminDocumentController::class, 'markReady']);
});