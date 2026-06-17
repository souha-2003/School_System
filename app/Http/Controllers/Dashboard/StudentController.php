<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Classroom;
use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{

    public function index()
    {
        // Filter
        $request = request();
        $query = Student::query();
        $name = $request->query('name');

        if($name){
            $query->where('name','like',"%$name%");
        }

        return view('dashboard.students.index',
        [
            'students' => $query->paginate(5),
        ]);
        // $students = Student::paginate(5);

        // return view('dashboard.students.index', compact('students'));
    }

    public function create()
    {
        $student = new Student();
        $classrooms = Classroom::all();

        return view('dashboard.students.create', compact('student', 'classrooms'));
    }

    public function store(Request $request)
    {
        $request->validate
        ([
            'name' => 'required',
            'email' => 'required|email',
            'birth_date' => 'nullable|date',
            'phone' => 'nullable',
            'classroom_id' => 'required',
        ]);

        $student = new Student();

        $student->name = $request->name;
        $student->email = $request->email;
        $student->birth_date = $request->birth_date;
        $student->phone = $request->phone;
        $student->classroom_id = $request->classroom_id;

        $student->save();

        return redirect()->route('dashboard.students.index') -> with('success', 'Student Created Successfully');
    }

     public function edit($id)
    {
        $student = Student::find($id);
        $classrooms = Classroom::all();

        return view('dashboard.students.edit', compact('student', 'classrooms'));
    }

    public function update(Request $request, $id)
    {
        $student = Student::find($id);

        $student->name = $request->name;
        $student->email = $request->email;
        $student->birth_date = $request->birth_date;
        $student->phone = $request->phone;
        $student->classroom_id = $request->classroom_id;

        $student->save();

        return redirect()->route('dashboard.students.index') -> with('success', 'Student Updated Successfully');
    }

    public function destroy($id)
    {
        $student = Student::find($id);

        $student->delete();

        return redirect()->route('dashboard.students.index') -> with('success', 'Student Deleted Successfully');
    }
}
