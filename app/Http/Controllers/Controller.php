<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StudentController extends Controller
{

    public function index()
    {

        $students = DB::table('students')->orderBy('id', 'desc')->get();

        return view('students.index', compact('students'));
    }


    public function create()
    {
        return view('students.create');
    }


    public function store(Request $request)

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:students,email',
            'phone' => 'required',
            'course' => 'required',
        ]);


        DB::table('students')->insert([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'course' => $request->course,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('students.index')->with('success', 'تم إضافة الطالب بنجاح!');
    }


    public function edit($id)
    {

        $student = DB::table('students')->where('id', $id)->first();

        if (!$student) {
            return redirect()->route('students.index')->with('error', 'الطالب غير موجود');
        }

        return view('students.edit', compact('student'));
    }
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:students,email,' . $id,
            'phone' => 'required',
            'course' => 'required',
        ]);

        DB::table('students')->where('id', $id)->update([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'course' => $request->course,
            'updated_at' => now(),
        ]);

        return redirect()->route('students.index')->with('success', 'تم تحديث بيانات الطالب بنجاح!');
    }


    public function destroy($id)
    {

        DB::table('students')->where('id', $id)->delete();

        return redirect()->route('students.index')->with('success', 'تم حذف الطالب بنجاح!');
    }
}
