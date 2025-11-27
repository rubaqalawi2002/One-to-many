<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Teacher;
use Illuminate\Http\Request;

class StudentController extends Controller
{

    public function index()
    {
       
        $students = Student::with('teacher')->get();
        return view('student.index', compact('students'));
    }




    public function create()
    {
        $teachers = Teacher::all();
        return view('student.create', compact('teachers'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'teacher_id' => 'required|exists:teachers,id',
        ]);
        Student::create($request->all());
        return redirect()->route('students.index')->with('success', 'success');
    }


    public function edit($id)
    {
        $student = Student::findOrFail($id);
        $teachers = Teacher::all();
        return view('student.edit', compact('student', 'teachers'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'teacher_id' => 'required|exists:teachers,id',
        ]);
        $student = Student::findOrFail($id);
        $student->update($request->all());
        return redirect()->route('students.index')->with('success', 'success');
    }


    public function destroy($id)
    {
        $student = Student::findOrFail($id);
        $student->delete();
        return redirect()->route('students.index')->with('success', 'success');
    }


    public function show($id)
    {
        $student = Student::with('teacher')->findOrFail($id);
        return view('student.show', compact('student'));
    }



    public function search(Request $request)
    {
        $query = $request->input('query');

        $students = Student::with('teacher')
            ->where(function ($q) use ($query) {
                $q->where('id', $query) // بحث بالـ ID
                    ->orWhere('name', 'LIKE', "%{$query}%") // بحث باسم الطالب
                    ->orWhereHas('teacher', function ($q2) use ($query) { // بحث باسم المعلم
                        $q2->where('name', 'LIKE', "%{$query}%");
                    });
            })
            ->get()
            ->map(function ($s) {
                return [
                    'id' => $s->id,
                    'name' => $s->name,
                    'teacher_name' => $s->teacher ? $s->teacher->name : '',
                ];
            });

        return response()->json($students);
    }
}
