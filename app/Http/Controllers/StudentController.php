<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Majors;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use App\Ai\Agents\AcedemicAgent;
use Laravel\Ai\Enums\Lab;

class StudentController extends Controller
{
    public function index()
    {
        if (! Gate::allows('view-student')) {
            abort(401);
        }

        $students = Student::with('major')->get();
        return view('students.index', compact('students'));
    }

    public function show(string $id)
    {
        if (! Gate::allows('view-student')) {
            abort(401);
        }

        $student = Student::with('major')->findOrFail($id);
        return view('students.show', compact('student'));
    }

    public function create()
    {
        if (! Gate::allows('store-student')) {
            abort(401);
        }

        $majors = Majors::all();
        return view('students.create', compact('majors'));
    }

    public function store(Request $request)
    {
        if (! Gate::allows('store-student')) {
            abort(401);
        }

        $request->validate([
            'name' => 'required',
            'student_id_number' => 'required|unique:students,student_id_number',
            'email' => 'required|email',
            'phone_number' => 'required',
            'birth_date' => 'required|date',
            'gender' => 'required',
            'status' => 'required',
            'majors' => 'required', 
        ]);

        Student::create([
            'name' => $request->name,
            'student_id_number' => $request->student_id_number,
            'email' => $request->email,
            'phone_number' => $request->phone_number,
            'birth_date' => $request->birth_date,
            'gender' => $request->gender,
            'status' => $request->status,
            'major_id' => $request->majors, 
        ]);

        return redirect()->route('students.index')->with('success', 'Student added successfully!');
    }

    public function edit(string $id)
    {
        if (! Gate::allows('edit-student')) {
            abort(401);
        }

        $student = Student::findOrFail($id);
        $majors = Majors::all();
        return view('students.edit', compact('student', 'majors'));
    }

    // Fungsi untuk menyimpan perubahan data mahasiswa
    public function update(Request $request, string $id)
    {
        if (! Gate::allows('edit-student')) {
            abort(401);
        }

        $student = Student::findOrFail($id);

        $request->validate([
            'name' => 'required',
            'student_id_number' => 'required|unique:students,student_id_number,' . $id,
            'email' => 'required|email',
            'phone_number' => 'required',
            'birth_date' => 'required|date',
            'gender' => 'required',
            'status' => 'required',
            'majors' => 'required',
        ]);

        $student->update([
            'name' => $request->name,
            'student_id_number' => $request->student_id_number,
            'email' => $request->email,
            'phone_number' => $request->phone_number,
            'birth_date' => $request->birth_date,
            'gender' => $request->gender,
            'status' => $request->status,
            'major_id' => $request->majors,
        ]);

        return redirect()->route('students.index')->with('success', 'Student updated successfully!');
    }

    // Fungsi untuk menghapus data mahasiswa
    public function destroy(string $id)
    {
        if (! Gate::allows('destroy-student')) {
            abort(401);
        }

        $student = Student::findOrFail($id);
        $student->delete();

        return redirect()->route('students.index')->with('success', 'Student deleted successfully!');
    }

    public function analyzeCareer(string $id)
    {
        if (! Gate::allows('view-student')) {
            abort(401);
        }

        $student = Student::with('major')->findOrFail($id);

        $response = AcedemicAgent::make()->prompt(
            "Berikan analisis terkait peluang karir
            dan saran akademik untuk mahasiswa bernama
            {$student->name} dari jurusan {$student->major?->name}.
            tidak perlu berikan pertanyaan lain, hanya berikan
            analisis berdasarkan data yang saya berikan.",
            provider: Lab::Gemini
        );

        return view('students.analysis', [
            'student' => $student,
            'analysis' => $response,
        ]);
    }
}