<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\TeacherController;
use App\Http\Controllers\Admin\JobController;
use App\Http\Controllers\Admin\MessageController;
use App\Http\Controllers\Admin\AdmissionController;
use App\Http\Controllers\Admin\JobApplicationController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\GradeController;
use App\Http\Controllers\Admin\GroupController;
use App\Http\Controllers\Admin\RubricController;
use App\Http\Controllers\Admin\MaterialController;
use App\Http\Controllers\Admin\InternalMessageController;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/conocenos', [PageController::class, 'about'])->name('about');
Route::get('/modelo-educativo', [PageController::class, 'educationalModel'])->name('educational-model');
Route::get('/niveles', [PageController::class, 'levels'])->name('levels');
Route::get('/instalaciones', [PageController::class, 'facilities'])->name('facilities');
Route::get('/bolsa-trabajo', [PageController::class, 'jobs'])->name('jobs');
Route::get('/admisiones', [PageController::class, 'admissions'])->name('admissions');
Route::post('/admisiones', [PageController::class, 'admissionsStore'])->name('admissions.store');
Route::get('/contacto', [PageController::class, 'contact'])->name('contact');
Route::post('/contacto', [PageController::class, 'contacto'])->name('contacto');
Route::post('/bolsa-trabajo/aplicar', [PageController::class, 'apply'])->name('jobs.apply');
Route::get('/admisiones/documentos/{token}', [PageController::class, 'documentos'])->name('admissions.documents');
Route::post('/admisiones/documentos/{token}', [PageController::class, 'documentosStore'])->name('admissions.documents.store');
Route::get('/bolsa-trabajo/documentos/{token}', [PageController::class, 'jobDocumentos'])->name('jobs.documents');
Route::post('/bolsa-trabajo/documentos/{token}', [PageController::class, 'jobDocumentosStore'])->name('jobs.documents.store');

Route::get('/login', function () {
    return redirect()->route('admin.login');
})->name('login');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    Route::get('/register', [RegisterController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);

    Route::middleware('auth')->group(function () {
        Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');

        Route::resource('teachers', TeacherController::class);
        Route::resource('jobs', JobController::class);
        Route::resource('messages', MessageController::class)->only(['index', 'show', 'destroy']);
        Route::resource('admissions', AdmissionController::class)->only(['index', 'show', 'update', 'destroy']);
        Route::resource('job-applications', JobApplicationController::class)->only(['index', 'show', 'update', 'destroy']);

        Route::resource('groups', GroupController::class)->except(['show']);
        Route::get('groups-report', [GroupController::class, 'report'])->name('groups.report');

        Route::resource('students', StudentController::class);
        Route::resource('grades', GradeController::class)->except(['show']);
        Route::resource('rubrics', RubricController::class)->except(['show']);
        Route::resource('materials', MaterialController::class)->except(['show']);
        Route::resource('internal-messages', InternalMessageController::class)->only(['index', 'create', 'store', 'show', 'destroy']);
    });
});
