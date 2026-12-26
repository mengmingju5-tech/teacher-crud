<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage as FacadesStorage;


class StudentController extends Controller
{
    public function index()
    {
        $students = Student::orderBy('id')->paginate(5);
        return view('students.index', compact('students'));
    }

    public function create()
    {
        return view('students.create');
    }

     public function store(Request $request)
    {
        $data = $request->validate([
            'full_name' => 'required',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048', //2048 KB = 2MB
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('students', 'public');
        }


        Student::create($data);
        return redirect()->route('students.index')->with('success', 'Student added.');
    }



        public function edit($id)
    {
        $student = Student::findOrFail($id);
        return view('students.edit', compact('student'));
    }

    public function update(Request $request, $id)
    {
        $student = Student::findOrFail($id);
        $data = $request->validate([
            'full_name' => 'required',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048', //2048 KB = 2MB
        ]);

        if ($request->hasFile('image')) {
            // Delete old image if exists
            if (
                $student->image &&
                $student->image !== 'blank.png' && //prevent deleting the blank.png
                FacadesStorage::disk('public')->exists($student->image)
            ) {
                FacadesStorage::disk('public')->delete($student->image);
            }
            $data['image'] = $request->file('image')->store('students', 'public'); //students in the folder
        }

        $student->update($data);
        return redirect()->route('students.index')->with('success', 'Student update.');
    }



   public function destroy($id)
    {
        $student = Student::findOrFail($id);

        if (
            $student->image &&
            $student->image !== 'blank.png' && //prevent deleting the blank.png
            FacadesStorage::disk('public')->exists($student->image)
        ) {
            FacadesStorage::disk('public')->delete($student->image);
        }


        $student->delete();
        return redirect()->route('students.index')->with('success', 'Student deleted.');
    }


}
