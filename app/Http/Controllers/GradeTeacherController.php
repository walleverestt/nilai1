<?php

namespace App\Http\Controllers;

use App\Models\Grade;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class GradeTeacherController extends Controller
{
    public function index(): View
    {
        $grades = Grade::with('teachers')->orderBy('name')->get();
        return view('grade_teachers.index', compact('grades'));
    }

    public function create(): View
    {
        $grades = Grade::orderBy('name')->get();
        $teachers = Teacher::orderBy('nama')->get();
        return view('grade_teachers.create', compact('grades', 'teachers'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'grade_id' => 'required|exists:grades,id',
            'teacher_id' => 'required|exists:teachers,id',
        ]);

        $grade = Grade::findOrFail($validated['grade_id']);
        $grade->teachers()->syncWithoutDetaching([$validated['teacher_id']]);

        return redirect()->route('grade-teachers.index')
            ->with('success', 'Guru berhasil ditugaskan ke kelas.');
    }

    public function destroy(Grade $grade, Teacher $teacher): RedirectResponse
    {
        $grade->teachers()->detach($teacher->id);

        return redirect()->route('grade-teachers.index')
            ->with('success', 'Tugas guru ke kelas berhasil dihapus.');
    }
}
