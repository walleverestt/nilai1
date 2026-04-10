@extends('layouts.app')

@section('content')
<div class="p-8">
    <div class="flex justify-between items-start mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Edit Siswa</h1>
            <p class="text-gray-600">Perbarui data siswa dengan benar</p>
            <p class="text-sm text-gray-500 mt-1">Siswa: <span class="font-semibold text-gray-900">{{ $student->name }}</span></p>
        </div>
        <a href="{{ route('students.index') }}" class="bg-maroon-50 hover:bg-maroon-100 text-maroon-900 px-6 py-3 rounded-xl font-semibold shadow-sm border border-maroon-200 transition-all duration-200">
            Kembali
        </a>
    </div>

    <div class="max-w-2xl bg-white rounded-2xl shadow-xl border border-maroon-200 overflow-hidden">
        <div class="p-8">
<form method="POST" action="{{ route('students.update', $student) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="space-y-6">
                        <div>
                            <label for="nis" class="block text-sm font-semibold text-gray-900 mb-2">NIS</label>
                            <x-text-input id="nis" name="nis" type="text" class="w-full bg-white border border-maroon-200" value="{{ old('nis', $student->nis) }}" required autofocus />
                            <x-input-error :messages="$errors->get('nis')" class="mt-2" />
                        </div>

                        <div>
                            <label for="name" class="block text-sm font-semibold text-gray-900 mb-2">Nama Lengkap</label>
                            <x-text-input id="name" name="name" type="text" class="w-full bg-white border border-maroon-200" value="{{ old('name', $student->name) }}" required />
                            <x-input-error :messages="$errors->get('name')" class="mt-2" />
                        </div>

                        <div>
                            <label for="gender" class="block text-sm font-semibold text-gray-900 mb-2">Jenis Kelamin</label>
                            <select id="gender" name="gender" class="w-full border border-maroon-200 bg-white focus:border-maroon-500 focus:ring-maroon-500 rounded-2xl shadow-sm" required>
                                <option value="">Pilih Gender</option>
                                <option value="L" {{ old('gender', $student->gender) == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                <option value="P" {{ old('gender', $student->gender) == 'P' ? 'selected' : '' }}>Perempuan</option>
                            </select>
                            <x-input-error :messages="$errors->get('gender')" class="mt-2" />
                        </div>

                        <div>
                            <label for="grade_id" class="block text-sm font-semibold text-gray-900 mb-2">Kelas</label>
                            <select id="grade_id" name="grade_id" class="w-full border border-maroon-200 bg-white focus:border-maroon-500 focus:ring-maroon-500 rounded-2xl shadow-sm" required>
                                <option value="">Pilih Kelas</option>
                                @foreach($grades as $grade)
                                    <option value="{{ $grade->id }}" {{ old('grade_id', $student->grade_id) == $grade->id ? 'selected' : '' }}>
                                        {{ $grade->name }}
                                    </option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('grade_id')" class="mt-2" />
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label for="tempat_lahir" class="block text-sm font-semibold text-gray-900 mb-2">Tempat Lahir</label>
                                <x-text-input id="tempat_lahir" name="tempat_lahir" type="text" class="w-full bg-white border border-maroon-200" value="{{ old('tempat_lahir', $student->tempat_lahir) }}" required />
                                <x-input-error :messages="$errors->get('tempat_lahir')" class="mt-2" />
                            </div>
                            <div>
                                <label for="tanggal_lahir" class="block text-sm font-semibold text-gray-900 mb-2">Tanggal Lahir</label>
                                <x-text-input id="tanggal_lahir" name="tanggal_lahir" type="date" class="w-full bg-white border border-maroon-200" value="{{ old('tanggal_lahir', $student->tanggal_lahir) }}" required />
                                <x-input-error :messages="$errors->get('tanggal_lahir')" class="mt-2" />
                            </div>
                        </div>

                        <div>
                            <label for="foto" class="block text-sm font-semibold text-gray-900 mb-2">Foto Siswa</label>
                            <input id="foto" name="foto" type="file" accept="image/*" class="w-full rounded-2xl border border-maroon-200 bg-white px-4 py-3 text-sm text-gray-700" />
                            <x-input-error :messages="$errors->get('foto')" class="mt-2" />
                        </div>

                        @if ($student->foto)
                        <div class="rounded-2xl border border-maroon-200 bg-maroon-50 p-4 text-sm text-gray-700">
                            Foto saat ini: <span class="font-semibold">{{ basename($student->foto) }}</span>
                        </div>
                        @endif
                </div>

                <div class="flex justify-end space-x-3 pt-8 border-t border-maroon-200 mt-8">
                    <button type="submit" class="px-8 py-3 bg-maroon-700 hover:bg-maroon-800 text-white font-semibold rounded-xl shadow-lg transition-all duration-200">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
