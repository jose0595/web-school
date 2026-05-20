<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Material;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MaterialController extends Controller
{
    public function index()
    {
        $materials = Material::with('teacher')->latest()->get();
        return view('admin.materials.index', compact('materials'));
    }

    public function create()
    {
        return view('admin.materials.form');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'file' => 'nullable|file|max:10240|mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,zip,rar,jpg,jpeg,png',
            'subject' => 'nullable|string|max:255',
            'level' => 'nullable|in:Kinder,Primaria,Ambos',
            'is_active' => 'boolean',
        ]);

        if ($request->hasFile('file')) {
            $validated['file_path'] = $request->file('file')->store('materials', 'public');
        }

        $validated['teacher_id'] = auth()->id();
        $validated['is_active'] = $request->boolean('is_active');
        Material::create($validated);

        return redirect()->route('admin.materials.index')
            ->with('success', 'Material subido correctamente.');
    }

    public function edit(Material $material)
    {
        return view('admin.materials.form', compact('material'));
    }

    public function update(Request $request, Material $material)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'file' => 'nullable|file|max:10240|mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,zip,rar,jpg,jpeg,png',
            'subject' => 'nullable|string|max:255',
            'level' => 'nullable|in:Kinder,Primaria,Ambos',
            'is_active' => 'boolean',
        ]);

        if ($request->hasFile('file')) {
            if ($material->file_path) {
                Storage::disk('public')->delete($material->file_path);
            }
            $validated['file_path'] = $request->file('file')->store('materials', 'public');
        }

        $validated['is_active'] = $request->boolean('is_active');
        $material->update($validated);

        return redirect()->route('admin.materials.index')
            ->with('success', 'Material actualizado correctamente.');
    }

    public function destroy(Material $material)
    {
        if ($material->file_path) {
            Storage::disk('public')->delete($material->file_path);
        }
        $material->delete();
        return redirect()->route('admin.materials.index')
            ->with('success', 'Material eliminado correctamente.');
    }
}
