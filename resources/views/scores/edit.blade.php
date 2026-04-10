@extends('layouts.app')

@section('content')
<div class="p-8">
    <div class="flex justify-between items-start mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Edit Nilai</h1>
            <p class="text-gray-600">Perbarui nilai siswa sesuai data.</p>
        </div>
        <a href="{{ route('scores.index') }}" class="bg-maroon-50 hover:bg-maroon-100 text-maroon-900 px-6 py-3 rounded-xl font-semibold shadow-sm border border-maroon-200 transition-all duration-200">
            Kembali
        </a>
    </div>

    <div class="max-w-3xl bg-white rounded-3xl shadow-xl border border-maroon-200 overflow-hidden">
        <div class="p-8">
            <form method="POST" action="{{ route('scores.update', $score) }}">
                @csrf
                @method('PUT')

                <div class="space-y-6">
                    <div>
                        <label for="id_siswa" class="block text-sm font-semibold text-gray-900 mb-2">Siswa</label>
                        <select id="id_siswa" name="id_siswa" class="w-full border border-maroon-200 bg-white focus:border-maroon-500 focus:ring-maroon-500 rounded-2xl shadow-sm" required>
                            <option value="">Pilih Siswa</option>
                            @foreach($students as $student)
                                <option value="{{ $student->id }}" {{ old('id_siswa', $score->id_siswa) == $student->id ? 'selected' : '' }}>{{ $student->name }}</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('id_siswa')" class="mt-2" />
                    </div>

                    <div>
                        <label for="id_mapel" class="block text-sm font-semibold text-gray-900 mb-2">Mapel</label>
                        <select id="id_mapel" name="id_mapel" class="w-full border border-maroon-200 bg-white focus:border-maroon-500 focus:ring-maroon-500 rounded-2xl shadow-sm" required>
                            <option value="">Pilih Mata Pelajaran</option>
                            @foreach($subjects as $subject)
                                <option value="{{ $subject->id }}" {{ old('id_mapel', $score->id_mapel) == $subject->id ? 'selected' : '' }}>{{ $subject->nama_mapel }}</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('id_mapel')" class="mt-2" />
                    </div>

                    <div>
                        <label for="id_guru" class="block text-sm font-semibold text-gray-900 mb-2">Guru</label>
                        <select id="id_guru" name="id_guru" class="w-full border border-maroon-200 bg-white focus:border-maroon-500 focus:ring-maroon-500 rounded-2xl shadow-sm" required>
                            <option value="">Pilih Guru</option>
                            @foreach($teachers as $teacher)
                                <option value="{{ $teacher->id }}" {{ old('id_guru', $score->id_guru) == $teacher->id ? 'selected' : '' }}>{{ $teacher->nama }}</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('id_guru')" class="mt-2" />
                    </div>

                    <div>
                        <label for="nilai" class="block text-sm font-semibold text-gray-900 mb-2">Nilai</label>
                        <x-text-input id="nilai" name="nilai" type="number" min="0" max="100" class="w-full bg-white border border-maroon-200" value="{{ old('nilai', $score->nilai) }}" required />
                        <x-input-error :messages="$errors->get('nilai')" class="mt-2" />
                    </div>
                </div>

                <div class="mt-10 flex justify-end">
                    <button type="submit" class="px-8 py-3 bg-maroon-800 hover:bg-maroon-700 text-white font-semibold rounded-2xl shadow-lg transition-all duration-200">
                        Update Nilai
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
