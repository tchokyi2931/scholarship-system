<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Scholarship;

class DashboardController extends Controller
{
    public function index()
    {
        $totalStudents = Student::count();
        $totalScholarships = Scholarship::count();
        $totalAmount = Scholarship::sum('amount');

        return view('dashboard', compact(
            'totalStudents',
            'totalScholarships',
            'totalAmount'
        ));
    }
}
