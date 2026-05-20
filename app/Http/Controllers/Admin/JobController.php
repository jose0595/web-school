<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JobPosting;
use App\Http\Requests\StoreJobRequest;
use App\Http\Requests\UpdateJobRequest;

class JobController extends Controller
{
    public function index()
    {
        $jobs = JobPosting::latest()->get();
        return view('admin.jobs.index', compact('jobs'));
    }

    public function create()
    {
        return view('admin.jobs.form');
    }

    public function store(StoreJobRequest $request)
    {
        JobPosting::create($request->validated());

        return redirect()->route('admin.jobs.index')
            ->with('success', 'Vacante publicada correctamente.');
    }

    public function edit(JobPosting $job)
    {
        return view('admin.jobs.form', compact('job'));
    }

    public function update(UpdateJobRequest $request, JobPosting $job)
    {
        $job->update($request->validated());

        return redirect()->route('admin.jobs.index')
            ->with('success', 'Vacante actualizada correctamente.');
    }

    public function destroy(JobPosting $job)
    {
        $job->delete();

        return redirect()->route('admin.jobs.index')
            ->with('success', 'Vacante eliminada correctamente.');
    }
}
