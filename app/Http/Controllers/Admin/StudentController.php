<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Group;
use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::with('group')->latest()->get();
        return view('admin.students.index', compact('students'));
    }

    public function create()
    {
        $groups = Group::where('is_active', true)->orderBy('name')->get();
        return view('admin.students.form', compact('groups'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
            'level' => 'required|in:Kinder,Primaria',
            'group_id' => 'nullable|exists:groups,id',
            'guardian_name' => 'nullable|string|max:255',
            'guardian_phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'birth_date' => 'nullable|date',
            'enrollment_date' => 'nullable|date',
            'status' => 'required|in:active,inactive,graduated',
            'notes' => 'nullable|string',
        ]);

        Student::create($validated);

        return redirect()->route('admin.students.index')
            ->with('success', 'Alumno registrado correctamente.');
    }

    public function show(Student $student)
    {
        $student->load('grades', 'group');
        return view('admin.students.show', compact('student'));
    }

    public function edit(Student $student)
    {
        $groups = Group::where('is_active', true)->orderBy('name')->get();
        return view('admin.students.form', compact('student', 'groups'));
    }

    public function update(Request $request, Student $student)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
            'level' => 'required|in:Kinder,Primaria',
            'group_id' => 'nullable|exists:groups,id',
            'guardian_name' => 'nullable|string|max:255',
            'guardian_phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'birth_date' => 'nullable|date',
            'enrollment_date' => 'nullable|date',
            'status' => 'required|in:active,inactive,graduated',
            'notes' => 'nullable|string',
        ]);

        $student->update($validated);

        return redirect()->route('admin.students.index')
            ->with('success', 'Alumno actualizado correctamente.');
    }

    public function destroy(Student $student)
    {
        $student->delete();
        return redirect()->route('admin.students.index')
            ->with('success', 'Alumno eliminado correctamente.');
    }
}
