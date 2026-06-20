<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\AbsenceController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', [HomeController::class, 'index'])->name('home');

// Auth routes (Guests only)
Route::middleware(['guest'])->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Logout route (Auth only)
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Chatbot route (Web AJAX)
Route::post('/chat', [\App\Http\Controllers\ChatController::class, 'handle'])->name('chat.message');

// Student routes (Auth + student role check)
Route::middleware(['auth', 'role:student'])->prefix('student')->group(function () {
    Route::get('/dashboard', [StudentController::class, 'dashboard'])->name('student.dashboard');
    Route::get('/apply', [StudentController::class, 'showApply'])->name('student.apply');
    Route::post('/apply', [StudentController::class, 'submitApply'])->name('student.apply.submit');
    Route::get('/receipt', [StudentController::class, 'downloadReceipt'])->name('student.receipt');
});

// Admin routes (Auth + admin role check)
Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/application/{id}', [AdminController::class, 'show'])->name('admin.show');
    Route::patch('/application/{id}/status', [AdminController::class, 'updateStatus'])->name('admin.status');

    // Document Requests
    Route::get('/document-requests', [AdminController::class, 'documentRequests'])->name('admin.document_requests');
    Route::patch('/document-request/{id}/status', [AdminController::class, 'updateDocumentRequestStatus'])->name('admin.document_request.status');
    Route::get('/document-request/{id}/download', [AdminController::class, 'downloadDocumentRequest'])->name('admin.document_request.download');
    // Enrollment Documents
    Route::get('/documents', [AdminController::class, 'documents'])->name('admin.documents');
    // Timetable (Emploi du Temps)
    Route::get('/timetable', [AdminController::class, 'timetable'])->name('admin.timetable');
    Route::post('/timetable', [AdminController::class, 'storeTimetable'])->name('admin.timetable.store');
    Route::delete('/timetable/{id}', [AdminController::class, 'destroyTimetable'])->name('admin.timetable.destroy');
    // Class Assignments
    Route::get('/class-assignments', [AdminController::class, 'classAssignments'])->name('admin.class_assignments');
    Route::post('/class-assignments', [AdminController::class, 'storeClassAssignment'])->name('admin.class_assignments.store');
    Route::delete('/class-assignments/{id}', [AdminController::class, 'destroyClassAssignment'])->name('admin.class_assignments.destroy');
    // Convocation aux Examens
    Route::get('/convocations', [AdminController::class, 'convocationIndex'])->name('admin.convocation.index');
    Route::get('/convocation/create', [AdminController::class, 'showConvocationForm'])->name('admin.convocation.create');
    Route::post('/convocation/store', [AdminController::class, 'storeConvocation'])->name('admin.convocation.store');
    Route::get('/convocation/{id}/download', [AdminController::class, 'downloadConvocation'])->name('admin.convocation.download');
    Route::delete('/convocation/{id}', [AdminController::class, 'destroyConvocation'])->name('admin.convocation.destroy');

    // Exam Grades (Notes d'Examens)
    Route::get('/grades', [\App\Http\Controllers\ExamGradeController::class, 'index'])->name('admin.grades.index');
    Route::post('/grades', [\App\Http\Controllers\ExamGradeController::class, 'store'])->name('admin.grades.store');
    Route::get('/grades/{id}/edit', [\App\Http\Controllers\ExamGradeController::class, 'edit'])->name('admin.grades.edit');
    Route::put('/grades/{id}', [\App\Http\Controllers\ExamGradeController::class, 'updateFromForm'])->name('admin.grades.update.form');
    Route::patch('/grades/{id}', [\App\Http\Controllers\ExamGradeController::class, 'update'])->name('admin.grades.update');
    Route::delete('/grades/{id}', [\App\Http\Controllers\ExamGradeController::class, 'destroy'])->name('admin.grades.destroy');
    // Per-student grade sheet
    Route::get('/grades/student/{studentId}', [\App\Http\Controllers\ExamGradeController::class, 'showStudent'])->name('admin.grades.student');
    Route::post('/grades/student/{studentId}', [\App\Http\Controllers\ExamGradeController::class, 'storeForStudent'])->name('admin.grades.student.store');
    // Per-student note form
    Route::get('/grades/student/{studentId}/note', [\App\Http\Controllers\ExamGradeController::class, 'noteForm'])->name('admin.grades.note_form');

    // Absences Management
    Route::get('/absences', [AbsenceController::class, 'index'])->name('admin.absences.index');
    Route::get('/absences/create', [AbsenceController::class, 'create'])->name('admin.absences.create');
    Route::post('/absences', [AbsenceController::class, 'store'])->name('admin.absences.store');
    Route::get('/absences/{id}/edit', [AbsenceController::class, 'edit'])->name('admin.absences.edit');
    Route::put('/absences/{id}', [AbsenceController::class, 'update'])->name('admin.absences.update');
    Route::patch('/absences/{id}/justify', [AbsenceController::class, 'justify'])->name('admin.absences.justify');
    Route::delete('/absences/{id}', [AbsenceController::class, 'destroy'])->name('admin.absences.destroy');
});