@extends('layouts.app')

@section('content')
<div class="p-8">
    <div class="flex justify-between items-start mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Edit Mata Pelajaran</h1>
            <p class="text-gray-600">Perbarui nama dan sks mapel.</p>
        </div>
        <a href="{{ route('subjects.index') }}" class="bg-maroon-50 hover:bg-maroon-100 text-maroon-900 px-6 py-3 rounded-xl font-semibold shadow-sm border border-maroon-200 transition-all duration-200">
            Kembali
        </a>
    </div>

    <div class="max-w-2xl bg-white rounded-3xl shadow-xl border border-maroon-200 overflow-hidden">
        <div class="p-8">
            <form method="POST" action="{{ route('subjects.update', $subject) }}">
                @csrf
                @method('PUT')

                <div class="space-y-6">
                    <div>
                        <label for="nama_mapel" class="block text-sm font-semibold text-gray-900 mb-2">Nama Mapel</label>
                        <x-text-input id="nama_mapel" name="nama_mapel" type="text" class="w-full bg-white border border-maroon-200" value="{{ old('nama_mapel', $subject->nama_mapel) }}" required />
                        <x-input-error :messages="$errors->get('nama_mapel')" class="mt-2" />
                    </div>

                    <div>
                        <label for="sks" class="block text-sm font-semibold text-gray-900 mb-2">SKS</label>
                        <x-text-input id="sks" name="sks" type="number" min="1" class="w-full bg-white border border-maroon-200" value="{{ old('sks', $subject->sks) }}" required />
                        <x-input-error :messages="$errors->get('sks')" class="mt-2" />
                    </div>
                </div>

                <div class="mt-10 flex justify-end">
                    <button type="submit" class="px-8 py-3 bg-maroon-800 hover:bg-maroon-700 text-white font-semibold rounded-2xl shadow-lg transition-all duration-200">
                        Update Mapel
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
