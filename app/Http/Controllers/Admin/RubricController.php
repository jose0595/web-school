<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Rubric;
use Illuminate\Http\Request;

class RubricController extends Controller
{
    public function index()
    {
        $rubrics = Rubric::latest()->get();
        return view('admin.rubrics.index', compact('rubrics'));
    }

    public function create()
    {
        return view('admin.rubrics.form');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'criteria' => 'required|json',
            'subject' => 'nullable|string|max:255',
            'level' => 'nullable|in:Kinder,Primaria,Ambos',
            'is_active' => 'boolean',
        ]);

        $validated['criteria'] = json_decode($validated['criteria'], true);
        $validated['is_active'] = $request->boolean('is_active');
        Rubric::create($validated);

        return redirect()->route('admin.rubrics.index')
            ->with('success', 'Rúbrica creada correctamente.');
    }

    public function edit(Rubric $rubric)
    {
        return view('admin.rubrics.form', compact('rubric'));
    }

    public function update(Request $request, Rubric $rubric)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'criteria' => 'required|json',
            'subject' => 'nullable|string|max:255',
            'level' => 'nullable|in:Kinder,Primaria,Ambos',
            'is_active' => 'boolean',
        ]);

        $validated['criteria'] = json_decode($validated['criteria'], true);
        $validated['is_active'] = $request->boolean('is_active');
        $rubric->update($validated);

        return redirect()->route('admin.rubrics.index')
            ->with('success', 'Rúbrica actualizada correctamente.');
    }

    public function destroy(Rubric $rubric)
    {
        $rubric->delete();
        return redirect()->route('admin.rubrics.index')
            ->with('success', 'Rúbrica eliminada correctamente.');
    }
}
