<?php

namespace App\Http\Controllers;

use App\Models\Score;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ScoreController extends Controller
{
    public function index(): View
    {
        $scores = Score::with(['student', 'subject', 'teacher'])->paginate(20);
        return view('scores.index', compact('scores'));
    }

    public function create(): View
    {
        $students = Student::orderBy('name')->get();
        $subjects = Subject::orderBy('nama_mapel')->get();
        $teachers = Teacher::orderBy('nama')->get();

        return view('scores.create', compact('students', 'subjects', 'teachers'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'id_siswa' => 'required|exists:students,id',
            'id_mapel' => 'required|exists:subjects,id',
            'id_guru' => 'required|exists:teachers,id',
            'nilai' => 'required|integer|min:0|max:100',
        ]);

        Score::create($validated);

        return redirect()->route('scores.index')
                         ->with('success', 'Nilai berhasil disimpan.');
    }

    public function show(Score $score): View
    {
        return view('scores.show', compact('score'));
    }

    public function edit(Score $score): View
    {
        $students = Student::orderBy('name')->get();
        $subjects = Subject::orderBy('nama_mapel')->get();
        $teachers = Teacher::orderBy('nama')->get();

        return view('scores.edit', compact('score', 'students', 'subjects', 'teachers'));
    }

    public function update(Request $request, Score $score): RedirectResponse
    {
        $validated = $request->validate([
            'id_siswa' => 'required|exists:students,id',
            'id_mapel' => 'required|exists:subjects,id',
            'id_guru' => 'required|exists:teachers,id',
            'nilai' => 'required|integer|min:0|max:100',
        ]);

        $score->update($validated);

        return redirect()->route('scores.index')
                         ->with('success', 'Nilai berhasil diperbarui.');
    }

    public function destroy(Score $score): RedirectResponse
    {
        $score->delete();

        return redirect()->route('scores.index')
                         ->with('success', 'Nilai berhasil dihapus.');
    }
}
