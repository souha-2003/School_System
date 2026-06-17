<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Classroom;
use App\Models\Teacher;
use Illuminate\Http\Request;

class TeacherController extends Controller
{
    public function index()
    {
        // Filter
        $request = request();
        $query = Teacher::query();
        $name = $request->query('name');

        if($name){
            $query->where('name','like',"%$name%");
        }

        return view('dashboard.teachers.index',
        [
            'teachers' => $query->paginate(5),
        ]);
        // $teachers = Teacher::paginate(5);
        // return view('dashboard.teachers.index', compact('teachers'));
    }

    public function create()
    {
        $teacher = new Teacher();
        $classrooms = Classroom::all();

        return view('dashboard.teachers.create', compact('teacher', 'classrooms'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'phone' => 'nullable',
            'specialization' => 'nullable',
            'classroom_id' => 'required',
        ]);

        $teacher = new Teacher();

        $teacher->name = $request->name;
        $teacher->email = $request->email;
        $teacher->phone = $request->phone;
        $teacher->specialization = $request->specialization;
        $teacher->classroom_id = $request->classroom_id;

        $teacher->save();

        return redirect()->route('dashboard.teachers.index') -> with('success', 'Student Created Successfully');
    }

    public function edit($id)
    {
        $teacher = Teacher::find($id);
        $classrooms = Classroom::all();

        return view('dashboard.teachers.edit', compact('teacher', 'classrooms'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'phone' => 'nullable',
            'specialization' => 'nullable',
            'classroom_id' => 'required',
        ]);

        $teacher = Teacher::find($id);

        $teacher->name = $request->name;
        $teacher->email = $request->email;
        $teacher->phone = $request->phone;
        $teacher->specialization = $request->specialization;
        $teacher->classroom_id = $request->classroom_id;

        $teacher->save();

        return redirect()->route('dashboard.teachers.index') -> with('success', 'Student Updated Successfully');
    }

    public function destroy($id)
    {
        $teacher = Teacher::find($id);

        $teacher->delete();

        return redirect()->route('dashboard.teachers.index') -> with('success', 'Student Deleted Successfully');
    }
}
