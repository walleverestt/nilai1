<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\GradeController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\ScoreController;
use App\Http\Controllers\GradeTeacherController;
use App\Http\Controllers\SubjectTeacherController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    $studentCount = \App\Models\Student::count();
    $teacherCount = \App\Models\Teacher::count();
    $gradeCount = \App\Models\Grade::count();
    $subjectCount = \App\Models\Subject::count();
    $scoreCount = \App\Models\Score::count();

    return view('dashboard', compact('studentCount', 'teacherCount', 'gradeCount', 'subjectCount', 'scoreCount'));
})->name('dashboard');

Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

Route::resource('grades', GradeController::class)->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);
Route::resource('students', StudentController::class)->except(['show']);
Route::resource('teachers', TeacherController::class)->except(['show']);
Route::resource('subjects', SubjectController::class)->except(['show']);
Route::resource('scores', ScoreController::class)->except(['show']);

Route::get('/grade-teachers', [GradeTeacherController::class, 'index'])->name('grade-teachers.index');
Route::get('/grade-teachers/create', [GradeTeacherController::class, 'create'])->name('grade-teachers.create');
Route::post('/grade-teachers', [GradeTeacherController::class, 'store'])->name('grade-teachers.store');
Route::delete('/grade-teachers/{grade}/{teacher}', [GradeTeacherController::class, 'destroy'])->name('grade-teachers.destroy');

Route::get('/subject-teachers', [SubjectTeacherController::class, 'index'])->name('subject-teachers.index');
Route::get('/subject-teachers/create', [SubjectTeacherController::class, 'create'])->name('subject-teachers.create');
Route::post('/subject-teachers', [SubjectTeacherController::class, 'store'])->name('subject-teachers.store');
Route::delete('/subject-teachers/{subject}/{teacher}', [SubjectTeacherController::class, 'destroy'])->name('subject-teachers.destroy');

require __DIR__.'/auth.php';
