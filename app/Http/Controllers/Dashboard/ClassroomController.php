<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Classroom;
use Illuminate\Http\Request;

class ClassroomController extends Controller
{
    //
    public function index()
    {
        // $classrooms = Classroom::paginate(5);
        // Filter
        $request = request();
        $query = Classroom::query();
        $name = $request->query('name');

        if($name){
            $query->where('name','like',"%$name%");
        }

        return view('dashboard.classrooms.index',
        [
            'classrooms' => $query->paginate(5),
        ]);
        // return view('dashboard.classrooms.index', compact('classrooms'));
    }

    public function create()
    {
        $classroom = new Classroom();

        return view('dashboard.classrooms.create', compact('classroom'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'capacity' => 'required|integer',
        ]);

        $classroom = new Classroom();

        $classroom->name = $request->name;
        $classroom->description = $request->description;
        $classroom->capacity = $request->capacity;

        $classroom->save();

        return redirect()->route('dashboard.classrooms.index') -> with('success', 'Classroom Created Successfully');
    }

     public function edit($id)
    {
        $classroom = Classroom::find($id);

        return view('dashboard.classrooms.edit', compact('classroom'));
    }

    public function update(Request $request, $id)
    {
        $classroom = Classroom::find($id);

        $classroom->name = $request->name;
        $classroom->description = $request->description;
        $classroom->capacity = $request->capacity;

        $classroom->save();

        return redirect()->route('dashboard.classrooms.index') -> with('success', 'Classroom Updated Successfully');
    }

    public function destroy($id)
    {
        $classroom = Classroom::find($id);

        $classroom->delete();

        return redirect()->route('dashboard.classrooms.index') -> with('success', 'Classroom Deleted Successfully');
    }

    public function show($id)
    {
        $classroom = Classroom::with(['students', 'teachers'])
            ->findOrFail($id);

        return view('dashboard.classrooms.show', compact('classroom'));
    }
}
