<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Teacher;
use App\Models\JobPosting;
use App\Models\ContactMessage;
use App\Models\Admission;
use App\Models\JobApplication;
use App\Models\Student;
use App\Models\Grade;
use App\Models\Group;
use App\Models\Rubric;
use App\Models\Material;
use App\Models\InternalMessage;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $teacherCount = Teacher::count();
        $jobCount = JobPosting::count();
        $messageCount = ContactMessage::count();
        $unreadMessages = ContactMessage::where('is_read', false)->count();
        $recentMessages = ContactMessage::latest()->take(5)->get();
        $admissionCount = Admission::count();
        $pendingAdmissions = Admission::where('status', 'pending')->count();
        $jobApplicationCount = JobApplication::count();
        $pendingJobApplications = JobApplication::where('status', 'pending')->count();
        $studentCount = Student::count();
        $gradeCount = Grade::count();
        $groupCount = Group::count();
        $rubricCount = Rubric::count();
        $materialCount = Material::count();
        $unreadInternalMessages = InternalMessage::where('receiver_id', auth()->id())->where('is_read', false)->count();

        return view('admin.dashboard', compact(
            'teacherCount', 'jobCount', 'messageCount',
            'unreadMessages', 'recentMessages',
            'admissionCount', 'pendingAdmissions',
            'jobApplicationCount', 'pendingJobApplications',
            'studentCount', 'gradeCount', 'groupCount', 'rubricCount', 'materialCount',
            'unreadInternalMessages'
        ));
    }
}
