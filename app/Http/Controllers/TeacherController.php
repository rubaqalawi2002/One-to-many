<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Teacher;
use Illuminate\Http\Request;

class TeacherController extends Controller
{
    public function index()

    {
        $teachers = Teacher::with('students')->get();
        return view('teachers.index', compact('teachers'));
    }



    public function create()
    {
        return view('teachers.create');
    }



    public function store(Request $request)


    {
        $request->validate(['name' => 'required']);
        Teacher::create($request->all());
        return redirect()->route('teachers.index')->with('success', 'success');
    }



    public function edit($id)

    {
        $teacher = Teacher::findOrFail($id);
        return view('teachers.edit', compact('teacher'));
    }



    public function update(Request $request, $id)
    {
        $request->validate(['name' => 'required']);
        $teacher = Teacher::findOrFail($id);
        $teacher->update($request->all());
        return redirect()->route('teachers.index')->with('success', 'success');
    }



    public function destroy($id)
    {
        $teacher = Teacher::findOrFail($id);
        $teacher->delete();
        return redirect()->route('teachers.index')->with('success', 'success');
    }


    public function show($id)

    {
        $teacher = Teacher::with('students')->findOrFail($id);
        return view('teachers.show', compact('teacher'));
    }




    public function search(Request $request)
    {
        $query = $request->input('query');

        $students = Student::with('teacher')
            ->where('id', $query) // يبحث حسب ID مباشرة إذا كان الرقم مطابق
            ->orWhere('name', 'LIKE', "%{$query}%") // يبحث حسب اسم الطالب
            ->orWhereHas('teacher', function ($q) use ($query) { // يبحث حسب اسم المعلم
                $q->where('name', 'LIKE', "%{$query}%");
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
