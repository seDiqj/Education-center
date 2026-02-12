<?php

// app/Http/Controllers/StudentController.php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends \Illuminate\Routing\Controller
{
    // لیست
    public function index()
    {
        $students = Student::latest()->get();
        return view('students.index', compact('students'));
    }

    // فرم افزودن
    public function create()
    {
        return view('students.create');
    }

    // ذخیره
    public function store(Request $request)
    {
        $request->validate([
            'name'=>'required',
            'phone'=>'required'
        ]);

        Student::create($request->all());

        return redirect()->route('students.index')
            ->with('success','Student Registered Successfully');
    }

    // پروفایل شاگرد
    public function show(Student $student)
    {
        return view('students.show', compact('student'));
    }

    // فرم ویرایش
    public function edit(Student $student)
    {
        return view('students.edit', compact('student'));
    }

    // آپدیت
    public function update(Request $request, Student $student)
    {
        $request->validate([
            'name'=>'required',
            'phone'=>'required'
        ]);

        $student->update($request->all());

        return redirect()->route('students.index')
            ->with('success','Student Updated Successfully');
    }

    // حذف
    public function destroy(Student $student)
    {
        $student->delete();
        return back()->with('success','Student Deleted');
    }
}
