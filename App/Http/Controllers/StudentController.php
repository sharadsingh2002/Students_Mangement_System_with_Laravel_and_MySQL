<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\StudentSubject;


class StudentController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;
        $query = Student::with('subjects');

        if ($search) {
            $query->where('name', 'LIKE', '%' . $search . '%')
                ->orWhere('email', 'LIKE', '%' . $search . '%');
        }
        $students = $query->paginate(5);
        return view('welcome', compact('students'));
    }


    public function store(Request $request)
    {
        $fileName = null;

        if ($request->hasFile('profile')) {
            $fileName = time() . '.' . $request->profile->extension();
            $request->profile->move(public_path('uploads'), $fileName);
        }

        $student = Student::create([
            'name' => $request->name,
            'email' => $request->email,
            'age' => $request->age,
            'profile' => $fileName,

        ]);

        StudentSubject::insert([
            'student_id' => $student->id,
            'subject' => $request->subjects,
            'marks' => $request->marks
        ]);

        return back()->with('success', 'Student added successfully!');
    }



    public function edit($id)
    {
        // $student = Student::find($id);
        $student = Student::where('id', '=', $id)->first();
        $sub_marks = StudentSubject::where('student_id', '=', $id)->get();
        return view('edit', compact('student', 'sub_marks'));
    }


    public function update(Request $req, $id)
    {
        $student = Student::find($id);

        if ($req->hasFile('profile')) {

            if ($student->profile && file_exists(public_path('uploads/' . $student->profile))) {
                unlink(public_path('uploads/' . $student->profile));
            }

            $fileName = time() . '.' . $req->profile->extension();
            $req->profile->move(public_path('uploads'), $fileName);

            $student->profile = $fileName;
        }

        $student->name = $req->name;
        $student->email = $req->email;
        $student->age = $req->age;
        $student->save();

        StudentSubject::where('student_id', $id)->delete();

        for ($i = 0; $i < count($req->subject); $i++) {

            StudentSubject::create([
                'student_id' => $id,
                'subject' => $req->subject[$i],
                'marks' => $req->marks[$i],
            ]);
        }
        return redirect('/');
    }



    public function destroy($id)
    {
        $student = Student::find($id);
        StudentSubject::where('student_id', $id)->delete();

        if ($student->profile && file_exists(public_path('uploads/' . $student->profile))) {
            unlink(public_path('uploads/' . $student->profile));
        };

        if ($student) {
            $student->delete();
        };

        return back()->with('DeleteStudent', 'Student Deleted Successfully');
    }


    public function addSubject(Request $req)
    {
        StudentSubject::insert([
            'student_id' => $req->student_id,
            'subject' => $req->subject,
            'marks' => $req->marks
        ]);
        return back()->with('subjectAdd', 'Subject Add Succesfully');
    }


    public function deleteSubject($id)
    {
        $subject = StudentSubject::find($id);
        if ($subject) {
            $subject->delete();

            return back()->with('deleteSubject', 'Delete subject succesfull');
        }

        return redirect('/')->with('error', 'subject not found');
    }
}
