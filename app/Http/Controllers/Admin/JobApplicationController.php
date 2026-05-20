<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\JobApplicationStatus;
use App\Models\JobApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class JobApplicationController extends Controller
{
    const TRANSITIONS = [
        'pending'   => ['reviewed', 'rejected'],
        'reviewed'  => ['interview', 'rejected'],
        'interview' => ['hired', 'rejected'],
    ];

    const TERMINAL = ['hired', 'rejected'];

    public function index()
    {
        $applications = JobApplication::with('jobPosting')->latest()->get();
        return view('admin.job-applications.index', compact('applications'));
    }

    public function show(JobApplication $jobApplication)
    {
        $jobApplication->load(['jobPosting', 'documents']);
        return view('admin.job-applications.show', compact('jobApplication'));
    }

    public function update(Request $request, JobApplication $jobApplication)
    {
        $validated = $request->validate([
            'status' => 'required|in:reviewed,interview,hired,rejected',
        ]);

        if (in_array($jobApplication->status, self::TERMINAL)) {
            return back()->withErrors(['status' => 'Esta postulación ya está cerrada. No se puede cambiar el estado.']);
        }

        $allowed = self::TRANSITIONS[$jobApplication->status] ?? [];
        if (!in_array($validated['status'], $allowed)) {
            return back()->withErrors(['status' => 'Transición de estado no válida.']);
        }

        $jobApplication->update($validated);

        if ($validated['status'] === 'hired') {
            $jobApplication->jobPosting->update(['is_active' => false]);
        }

        if (!in_array($validated['status'], ['pending'])) {
            try {
                Mail::to($jobApplication->email)->send(new JobApplicationStatus($jobApplication));
            } catch (\Exception $e) {
                // Log error but don't block the update
            }
        }

        return back()->with('success', 'Estado actualizado correctamente.');
    }

    public function destroy(JobApplication $jobApplication)
    {
        $jobApplication->delete();

        return redirect()->route('admin.job-applications.index')
            ->with('success', 'Solicitud eliminada correctamente.');
    }
}