<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\ClassRoom;
use App\Models\Payment;

class ReportController extends \Illuminate\Routing\Controller
{
    /**
     * Display the report dashboard.
     */
    public function index()
    {
        // تعداد شاگردان
        $totalStudents = Student::count();

        // تعداد کلاس‌ها
        $totalClasses = ClassRoom::count();

        // درآمد امروز
        $todayIncome = Payment::whereDate('payment_date', now())->sum('amount');

        // درآمد این ماه
        $monthIncome = Payment::whereMonth('payment_date', now()->month)->sum('amount');

        // درآمد کل
        $totalIncome = Payment::sum('amount');

        // آخرین پرداخت‌ها
        $latestPayments = Payment::with('student')->latest()->take(10)->get();

        // آخرین شاگردان
        $latestStudents = Student::latest()->take(10)->get();

        return view('reports.index', compact(
            'totalStudents',
            'totalClasses',
            'todayIncome',
            'monthIncome',
            'totalIncome',
            'latestPayments',
            'latestStudents'
        ));
    }
}
