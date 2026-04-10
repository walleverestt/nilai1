@extends('layouts.app')

@section('content')
<div class="p-8">
    <div class="flex justify-between items-start mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Tambah Penugasan Guru ke Mapel</h1>
            <p class="text-gray-600">Pilih mata pelajaran dan guru untuk membuat penugasan baru.</p>
        </div>
        <a href="{{ route('subject-teachers.index') }}" class="px-6 py-3 bg-gray-100 hover:bg-gray-200 text-gray-900 rounded-xl font-semibold shadow-sm transition-all duration-200">
            Kembali
        </a>
    </div>

    <div class="max-w-2xl bg-white rounded-3xl shadow-xl border border-[#1a0000] overflow-hidden">
        <div class="p-8">
            <form action="{{ route('subject-teachers.store') }}" method="POST">
                @csrf

                <div class="space-y-6">
                    <div>
                        <label for="subject_id" class="block text-sm font-semibold text-gray-900 mb-2">Mata Pelajaran</label>
                        <select id="subject_id" name="subject_id" class="w-full border border-gray-300 rounded-2xl px-4 py-3" required>
                            <option value="">Pilih Mapel</option>
                            @foreach($subjects as $subject)
                                <option value="{{ $subject->id }}">{{ $subject->nama_mapel }}</option>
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
