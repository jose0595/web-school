<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use App\Models\JobPosting;
use App\Models\ContactMessage;
use App\Models\Admission;
use App\Models\AdmissionDocument;
use App\Models\JobApplication;
use App\Models\JobApplicationDocument;
use App\Http\Requests\StoreAdmissionRequest;
use App\Http\Requests\StoreJobApplicationRequest;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        $teachers = Teacher::where('is_active', true)->orderBy('order')->get();
        $jobs = JobPosting::where('is_active', true)->latest()->get();
        return view('public.home', compact('teachers', 'jobs'));
    }

    public function about()
    {
        $teachers = Teacher::where('is_active', true)->orderBy('order')->get();
        return view('public.about', compact('teachers'));
    }

    public function educationalModel()
    {
        return view('public.educational-model');
    }

    public function levels()
    {
        return view('public.levels');
    }

    public function facilities()
    {
        return view('public.facilities');
    }

    public function jobs()
    {
        $jobs = JobPosting::where('is_active', true)->latest()->get();
        return view('public.jobs', compact('jobs'));
    }

    public function admissions()
    {
        return view('public.admissions');
    }

    public function admissionsStore(StoreAdmissionRequest $request)
    {
        Admission::create($request->validated());

        return back()->with('success', 'Solicitud de admisión recibida correctamente. Nos pondremos en contacto pronto.');
    }

    public function apply(StoreJobApplicationRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('cv')) {
            $data['cv'] = $request->file('cv')->store('cvs', 'public');
        }

        JobApplication::create($data);

        return back()->with('success', 'Solicitud enviada correctamente. Te contactaremos pronto.');
    }

    public function documentos($token)
    {
        $admission = Admission::where('access_token', $token)->firstOrFail();

        if ($admission->status !== 'accepted') {
            return redirect()->route('home')->with('error', 'No tienes acceso a esta sección.');
        }

        return view('public.documents', compact('admission'));
    }

    public function documentosStore(Request $request, $token)
    {
        $admission = Admission::where('access_token', $token)->firstOrFail();

        if ($admission->status !== 'accepted') {
            return response()->json(['ok' => false, 'message' => 'No tienes acceso.'], 403);
        }

        $docs = $request->validate([
            'docs' => 'required|array',
            'docs.*.category' => 'required|in:parent,student',
            'docs.*.name' => 'required|string|max:255',
            'docs.*.file' => 'required|file|mimes:pdf,jpg,jpeg,png|max:10240',
        ]);

        foreach ($docs['docs'] as $doc) {
            $path = $doc['file']->store('admission-docs', 'public');
            AdmissionDocument::create([
                'admission_id' => $admission->id,
                'category' => $doc['category'],
                'name' => $doc['name'],
                'file_path' => $path,
            ]);
        }

        $admission->update(['documents_submitted' => true]);

        return response()->json(['ok' => true, 'message' => 'Documentos enviados correctamente.']);
    }

    public function jobDocumentos($token)
    {
        $application = JobApplication::where('access_token', $token)->firstOrFail();

        if (!in_array($application->status, ['reviewed', 'contacted'])) {
            return redirect()->route('home')->with('error', 'No tienes acceso a esta sección.');
        }

        $application->load('documents');
        return view('public.job-documents', compact('application'));
    }

    public function jobDocumentosStore(Request $request, $token)
    {
        $application = JobApplication::where('access_token', $token)->firstOrFail();

        if (!in_array($application->status, ['reviewed', 'contacted'])) {
            return response()->json(['ok' => false, 'message' => 'No tienes acceso.'], 403);
        }

        $docs = $request->validate([
            'docs' => 'required|array',
            'docs.*.name' => 'required|string|max:255',
            'docs.*.file' => 'required|file|mimes:pdf,jpg,jpeg,png|max:10240',
        ]);

        foreach ($docs['docs'] as $doc) {
            $path = $doc['file']->store('job-docs', 'public');
            JobApplicationDocument::create([
                'job_application_id' => $application->id,
                'name' => $doc['name'],
                'file_path' => $path,
            ]);
        }

        $application->update(['documents_submitted' => true]);

        return response()->json(['ok' => true, 'message' => 'Documentos enviados correctamente.']);
    }

    public function contact()
    {
        return view('public.contact');
    }

    public function contacto(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'message' => 'required|string',
        ]);

        ContactMessage::create($validated);

        return back()->with('success', 'Mensaje enviado correctamente. Nos pondremos en contacto pronto.');
    }
}
