<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\StudentRecord;

class StudentController extends Controller
{
    protected $student;
    protected $studentRecord;

    public function __construct()
    {
        $this->student = new Student();
        $this->studentRecord = new StudentRecord();
    }

    public function index()
    {
        $response['students'] = $this->student->all();
        return view('pages.student.index')->with($response);
    }

    public function save(Request $request)
    {
        $request->validate([
            'student_name' => 'required|string|max:255',
            'dob' => 'required|date',
            'address' => 'nullable|string|max:500',
        ]);

        $this->student->create($request->all());
        return redirect()->back()->with('success', 'Student registered successfully.');
    }

    public function delete($student_id)
    {
        $student = $this->student->findOrFail($student_id);
        $student->delete();

        return redirect()->back()->with('success', 'Student deleted successfully.');
    }

    public function edit($id)
    {
        $student = Student::findOrFail($id);
        return view('pages.student.edit', compact('student'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'student_name' => 'required|string|max:255',
            'dob' => 'required|date',
            'address' => 'required|string|max:500',
        ]);

        $student = Student::findOrFail($id);
        $student->update([
            'student_name' => $request->student_name,
            'dob' => $request->dob,
            'address' => $request->address,
        ]);

        return redirect()->route('student')->with('success', 'Student updated successfully!');
    }

    public function vewRecords($stu_id)
    {
        $response['student'] = $this->student->findOrFail($stu_id);
        $response['studentRecord'] = $this->studentRecord->where('student_id', $stu_id)->get();

        return view('pages.student.manage')->with($response);
    }

    public function saveRecord(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'type' => 'nullable|string|max:255',
            'details' => 'nullable|string',
        ]);

        $this->studentRecord->create($request->all());
        return redirect()->back()->with('success', 'Student record added.');
    }
}
