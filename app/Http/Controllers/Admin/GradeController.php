<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Grade;
use App\Models\Group;
use App\Models\Student;
use Illuminate\Http\Request;

class GradeController extends Controller
{
    public function index()
    {
        $grades = Grade::with('student', 'group')->latest()->get();
        return view('admin.grades.index', compact('grades'));
    }

    public function create()
    {
        $groups = Group::where('is_active', true)->orderBy('name')->get();
        $students = Student::where('status', 'active')->orderBy('name')->get();
        return view('admin.grades.form', compact('students', 'groups'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'group_id' => 'nullable|exists:groups,id',
            'subject' => 'required|string|max:255',
            'grade' => 'nullable|numeric|min:0|max:100',
            'period' => 'required|string|max:255',
            'academic_year' => 'required|string|max:255',
            'notes' => 'nullable|string',
        ]);

        $validated['teacher_id'] = auth()->id();
        Grade::create($validated);

        return redirect()->route('admin.grades.index')
            ->with('success', 'Calificación registrada correctamente.');
    }

    public function edit(Grade $grade)
    {
        $groups = Group::where('is_active', true)->orderBy('name')->get();
        $students = Student::where('status', 'active')->orderBy('name')->get();
        return view('admin.grades.form', compact('grade', 'students', 'groups'));
    }

    public function update(Request $request, Grade $grade)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'group_id' => 'nullable|exists:groups,id',
            'subject' => 'required|string|max:255',
            'grade' => 'nullable|numeric|min:0|max:100',
            'period' => 'required|string|max:255',
            'academic_year' => 'required|string|max:255',
            'notes' => 'nullable|string',
        ]);

        $grade->update($validated);

        return redirect()->route('admin.grades.index')
            ->with('success', 'Calificación actualizada correctamente.');
    }

    public function destroy(Grade $grade)
    {
        $grade->delete();
        return redirect()->route('admin.grades.index')
            ->with('success', 'Calificación eliminada correctamente.');
    }
}
