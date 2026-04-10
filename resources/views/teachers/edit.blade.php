@extends('layouts.app')

@section('content')
<div class="p-8">
    <div class="flex justify-between items-start mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Edit Guru</h1>
            <p class="text-gray-600">Perbarui data guru sesuai kebutuhan.</p>
        </div>
        <a href="{{ route('teachers.index') }}" class="bg-maroon-50 hover:bg-maroon-100 text-maroon-900 px-6 py-3 rounded-xl font-semibold shadow-sm border border-maroon-200 transition-all duration-200">
            Kembali
        </a>
    </div>

    <div class="max-w-3xl bg-white rounded-3xl shadow-xl border border-maroon-200 overflow-hidden">
        <div class="p-8">
            <form method="POST" action="{{ route('teachers.update', $teacher) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="space-y-6">
                    <div>
                        <label for="nip" class="block text-sm font-semibold text-gray-900 mb-2">NIP</label>
                        <x-text-input id="nip" name="nip" type="text" class="w-full bg-white border border-maroon-200" value="{{ old('nip', $teacher->nip) }}" required autofocus />
                        <x-input-error :messages="$errors->get('nip')" class="mt-2" />
                    </div>

                    <div>
                        <label for="nama" class="block text-sm font-semibold text-gray-900 mb-2">Nama Guru</label>
                        <x-text-input id="nama" name="nama" type="text" class="w-full bg-white border border-maroon-200" value="{{ old('nama', $teacher->nama) }}" required />
                        <x-input-error :messages="$errors->get('nama')" class="mt-2" />
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="jk" class="block text-sm font-semibold text-gray-900 mb-2">Jenis Kelamin</label>
                            <select id="jk" name="jk" class="w-full border border-maroon-200 bg-white focus:border-maroon-500 focus:ring-maroon-500 rounded-2xl shadow-sm" required>
                                <option value="">Pilih Gender</option>
                                <option value="L" {{ old('jk', $teacher->jk) == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                <option value="P" {{ old('jk', $teacher->jk) == 'P' ? 'selected' : '' }}>Perempuan</option>
                            </select>
                            <x-input-error :messages="$errors->get('jk')" class="mt-2" />
                        </div>
                        <div>
                            <label for="telepon" class="block text-sm font-semibold text-gray-900 mb-2">Telepon</label>
                            <x-text-input id="telepon" name="telepon" type="text" class="w-full bg-white border border-maroon-200" value="{{ old('telepon', $teacher->telepon) }}" required />
                            <x-input-error :messages="$errors->get('telepon')" class="mt-2" />
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="tempat_lahir" class="block text-sm font-semibold text-gray-900 mb-2">Tempat Lahir</label>
                            <x-text-input id="tempat_lahir" name="tempat_lahir" type="text" class="w-full bg-white border border-maroon-200" value="{{ old('tempat_lahir', $teacher->tempat_lahir) }}" required />
                            <x-input-error :messages="$errors->get('tempat_lahir')" class="mt-2" />
                        </div>
                        <div>
                            <label for="tanggal_lahir" class="block text-sm font-semibold text-gray-900 mb-2">Tanggal Lahir</label>
                            <x-text-input id="tanggal_lahir" name="tanggal_lahir" type="date" class="w-full bg-white border border-maroon-200" value="{{ old('tanggal_lahir', $teacher->tanggal_lahir) }}" required />
                            <x-input-error :messages="$errors->get('tanggal_lahir')" class="mt-2" />
                        </div>
                    </div>

                    <div>
                        <label for="foto" class="block text-sm font-semibold text-gray-900 mb-2">Foto Guru</label>
                        <input id="foto" name="foto" type="file" accept="image/*" class="w-full rounded-2xl border border-maroon-200 bg-white px-4 py-3 text-sm text-gray-700" />
                        <x-input-error :messages="$errors->get('foto')" class="mt-2" />
                    </div>

                    @if ($teacher->foto)
                    <div class="rounded-2xl border border-maroon-200 bg-maroon-50 p-4 text-sm text-gray-700">
                        Foto saat ini: <span class="font-semibold">{{ basename($teacher->foto) }}</span>
                    </div>
                    @endif
                </div>

                <div class="mt-10 flex justify-end gap-3">
                    <button type="submit" class="px-8 py-3 bg-maroon-800 hover:bg-maroon-700 text-white font-semibold rounded-2xl shadow-lg transition-all duration-200">
                        Update Guru
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
