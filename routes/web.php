<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ClassRoomController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\Auth\LoginController;

/*
|--------------------------------------------------------------------------
| Public Routes (بدون لاگین)
|--------------------------------------------------------------------------
*/

// صفحه اصلی → لاگین
Route::get('/', function () {
    return redirect()->route('login');
});

// Login
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.submit');


/*
|--------------------------------------------------------------------------
| Protected Routes (نیاز به لاگین)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', function(){
        return view('dashboard', [
            'students' => \App\Models\Student::count(),
            'todayIncome' => \App\Models\Payment::whereDate('payment_date', now())->sum('amount'),
            'monthIncome' => \App\Models\Payment::whereMonth('payment_date', now()->month)->sum('amount'),
            'recentStudents' => \App\Models\Student::latest()->take(5)->get(),
            'recentPayments' => \App\Models\Payment::with('student')->latest()->take(5)->get(),
        ]);
    })->name('dashboard');

    // Resources
    Route::resource('students', StudentController::class);
    Route::resource('payments', PaymentController::class);
    Route::resource('classes', ClassRoomController::class);
    Route::get('/reports', [ReportController::class, 'index'])->name('reports');
    Route::resource('teachers', TeacherController::class);

    // Logout
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
});
