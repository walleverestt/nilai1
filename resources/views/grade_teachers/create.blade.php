@extends('layouts.app')

@section('content')
<div class="p-8">
    <div class="flex justify-between items-start mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Tambah Penugasan Guru ke Kelas</h1>
            <p class="text-gray-600">Pilih kelas dan guru untuk membuat penugasan baru.</p>
        </div>
        <a href="{{ route('grade-teachers.index') }}" class="px-6 py-3 bg-gray-100 hover:bg-gray-200 text-gray-900 rounded-xl font-semibold shadow-sm transition-all duration-200">
            Kembali
        </a>
    </div>

    <div class="max-w-2xl bg-white rounded-3xl shadow-xl border border-[#1a0000] overflow-hidden">
        <div class="p-8">
            <form action="{{ route('grade-teachers.store') }}" method="POST">
                @csrf

                <div class="space-y-6">
                    <div>
                        <label for="grade_id" class="block text-sm font-semibold text-gray-900 mb-2">Kelas</label>
                        <select id="grade_id" name="grade_id" class="w-full border border-gray-300 rounded-2xl px-4 py-3" required>
                            <option value="">Pilih Kelas</option>
                            @foreach($grades as $grade)
                                <option value="{{ $grade->id }}">{{ $grade->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="teacher_id" class="block text-sm font-semibold text-gray-900 mb-2">Guru</label>
                        <select id="teacher_id" name="teacher_id" class="w-full border border-gray-300 rounded-2xl px-4 py-3" required>
                            <option value="">Pilih Guru</option>
                            @foreach($teachers as $teacher)
                                <option value="{{ $teacher->id }}">{{ $teacher->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="mt-10 flex justify-end">
                    <button type="submit" class="px-8 py-3 bg-[#1a0000] hover:bg-[#330000] text-white rounded-xl font-semibold transition-all duration-200">
                        Simpan Penugasan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
