<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SubjectTeacherController extends Controller
{
    public function index(): View
    {
        $subjects = Subject::with('teachers')->orderBy('nama_mapel')->get();
        return view('subject_teachers.index', compact('subjects'));
    }

    public function create(): View
    {
        $subjects = Subject::orderBy('nama_mapel')->get();
        $teachers = Teacher::orderBy('nama')->get();
        return view('subject_teachers.create', compact('subjects', 'teachers'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'subject_id' => 'required|exists:subjects,id',
            'teacher_id' => 'required|exists:teachers,id',
        ]);

        $subject = Subject::findOrFail($validated['subject_id']);
        $subject->teachers()->syncWithoutDetaching([$validated['teacher_id']]);

        return redirect()->route('subject-teachers.index')
            ->with('success', 'Guru berhasil ditugaskan pada mata pelajaran.');
    }

    public function destroy(Subject $subject, Teacher $teacher): RedirectResponse
    {
        $subject->teachers()->detach($teacher->id);

        return redirect()->route('subject-teachers.index')
            ->with('success', 'Tugas guru pada mata pelajaran berhasil dihapus.');
    }
}
