<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Group;
use App\Models\Teacher;
use App\Models\Grade;
use App\Models\Student;
use Illuminate\Http\Request;

class GroupController extends Controller
{
    public function index()
    {
        $groups = Group::with('teacher')->latest()->get();
        return view('admin.groups.index', compact('groups'));
    }

    public function create()
    {
        $teachers = Teacher::orderBy('name')->get();
        return view('admin.groups.form', compact('teachers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'level' => 'required|in:Kinder,Primaria',
            'teacher_id' => 'required|exists:teachers,id',
            'academic_year' => 'required|string|max:255',
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);

        Group::create($validated);

        return redirect()->route('admin.groups.index')
            ->with('success', 'Grupo creado correctamente.');
    }

    public function edit(Group $group)
    {
        $teachers = Teacher::orderBy('name')->get();
        return view('admin.groups.form', compact('group', 'teachers'));
    }

    public function update(Request $request, Group $group)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'level' => 'required|in:Kinder,Primaria',
            'teacher_id' => 'required|exists:teachers,id',
            'academic_year' => 'required|string|max:255',
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);

        $group->update($validated);

        return redirect()->route('admin.groups.index')
            ->with('success', 'Grupo actualizado correctamente.');
    }

    public function destroy(Group $group)
    {
        $group->delete();
        return redirect()->route('admin.groups.index')
            ->with('success', 'Grupo eliminado correctamente.');
    }

    public function report()
    {
        $groups = Group::with(['teacher', 'students', 'grades.student'])->latest()->get();

        $gradesByGroup = [];
        foreach ($groups as $group) {
            $subjects = $group->grades->groupBy('subject')->map(function ($grades) {
                $avg = $grades->avg('grade');
                $count = $grades->count();
                $passed = $grades->where('grade', '>=', 70)->count();
                $failed = $grades->where('grade', '<', 70)->count();
                return compact('avg', 'count', 'passed', 'failed');
            });

            $studentGrades = [];
            foreach ($group->students as $student) {
                $studentGrades[$student->id] = [
                    'name' => $student->name,
                    'grades' => $group->grades->where('student_id', $student->id)->groupBy('subject')->map(function ($gs) {
                        return $gs->avg('grade');
                    }),
                ];
            }

            $gradesByGroup[$group->id] = [
                'group' => $group,
                'subjects' => $subjects,
                'studentGrades' => $studentGrades,
                'studentCount' => $group->students->count(),
                'gradeCount' => $group->grades->count(),
            ];
        }

        return view('admin.groups.report', compact('gradesByGroup'));
    }
}
