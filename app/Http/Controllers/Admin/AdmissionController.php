<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\AdmissionStatus;
use App\Models\Admission;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class AdmissionController extends Controller
{
    const TRANSITIONS = [
        'pending'  => ['in_review', 'rejected'],
        'in_review' => ['accepted', 'rejected'],
    ];

    const TERMINAL = ['accepted', 'rejected'];

    public function index()
    {
        $admissions = Admission::latest()->get();
        return view('admin.admissions.index', compact('admissions'));
    }

    public function show(Admission $admission)
    {
        $admission->load('documents');
        return view('admin.admissions.show', compact('admission'));
    }

    public function update(Request $request, Admission $admission)
    {
        $validated = $request->validate([
            'status' => 'required|in:in_review,accepted,rejected',
        ]);

        if (in_array($admission->status, self::TERMINAL)) {
            return back()->withErrors(['status' => 'Esta solicitud ya está cerrada. No se puede cambiar el estado.']);
        }

        $allowed = self::TRANSITIONS[$admission->status] ?? [];
        if (!in_array($validated['status'], $allowed)) {
            return back()->withErrors(['status' => 'Transición de estado no válida.']);
        }

        $admission->update($validated);

        if ($validated['status'] === 'accepted') {
            Student::create([
                'name'            => $admission->student_name,
                'email'           => $admission->parent_email,
                'phone'           => $admission->parent_phone,
                'level'           => $admission->level,
                'guardian_name'   => $admission->parent_name,
                'guardian_phone'  => $admission->parent_phone,
                'enrollment_date' => now(),
                'status'          => 'active',
            ]);
        }

        if ($validated['status'] !== 'pending') {
            try {
                Mail::to($admission->parent_email)->send(new AdmissionStatus($admission));
            } catch (\Exception $e) {
                // Log error but don't block the update
            }
        }

        return back()->with('success', 'Estado actualizado correctamente.');
    }

    public function destroy(Admission $admission)
    {
        $admission->delete();
        return redirect()->route('admin.admissions.index')
            ->with('success', 'Solicitud eliminada correctamente.');
    }
}