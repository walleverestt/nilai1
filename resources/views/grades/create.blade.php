@extends('layouts.app')

@section('content')
<div class="p-8">
    <!-- Header -->
    <div class="flex justify-between items-start mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Tambah Kelas Baru</h1>
            <p class="text-gray-600">Isi data kelas dengan lengkap dan akurat</p>
        </div>
        <a href="{{ route('grades.index') }}" class="bg-maroon-50 hover:bg-maroon-100 text-maroon-900 px-6 py-3 rounded-xl font-semibold shadow-sm border border-maroon-200 transition-all duration-200">
    </div>

    <!-- Form Card -->
    <div class="max-w-2xl bg-white rounded-2xl shadow-xl border border-maroon-200 overflow-hidden">
        <div class="p-8">
            <!-- Success/Error Messages -->
            @if (session('success'))
                <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-xl">
                    <div class="flex">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="20" height="20" class="text-green-500 shrink-0 mt-0.5">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        <div class="ms-3">
                            <p class="font-semibold text-green-800">{{ session('success') }}</p>
                        </div>
                    </div>
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-xl">
                    <div class="flex">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="20" height="20" class="text-red-500 shrink-0 mt-0.5">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                        <div class="ms-3">
                            <p class="font-semibold text-red-800">Ada kesalahan:</p>
                            <ul class="mt-2 text-sm text-red-700 list-disc list-inside">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Form -->
            <form method="POST" action="{{ route('grades.store') }}">
                @csrf
                
                <div class="space-y-6">
                    <!-- Nama Kelas -->
                    <div>
                        <label for="name" class="block text-sm font-semibold text-gray-900 mb-2">Nama Kelas</label>
                        <x-text-input id="name" name="name" type="text" class="w-full" :value="old('name')" required autofocus autocomplete="name" placeholder="Contoh: XII IPA 1" />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <!-- Kapasitas -->
                    <div>
                        <label for="capacity" class="block text-sm font-semibold text-gray-900 mb-2">Kapasitas Siswa</label>
                        <x-text-input id="capacity" name="capacity" type="number" min="1" class="w-full" :value="old('capacity')" required autocomplete="capacity" placeholder="Contoh: 36" />
                        <x-input-error :messages="$errors->get('capacity')" class="mt-2" />
                        <p class="mt-1 text-sm text-gray-500">Jumlah maksimal siswa dalam kelas ini</p>
                    </div>

                    <!-- Semester/Term -->
                    <div>
                        <label for="term" class="block text-sm font-semibold text-gray-900 mb-2">Semester / Term</label>
                        <x-text-input id="term" name="term" type="text" class="w-full" :value="old('term')" required autocomplete="term" placeholder="Contoh: Ganjil 2024/2025" />
                        <x-input-error :messages="$errors->get('term')" class="mt-2" />
                    </div>
                </div>

                <!-- Buttons -->
                <div class="flex justify-end space-x-3 pt-8 border-t border-maroon-200 mt-8">
                    <a href="{{ route('grades.index') }}" class="px-8 py-3 border border-gray-300 text-gray-700 font-semibold rounded-xl hover:bg-gray-50 transition-all duration-200">
                        Batal
                    </a>
                    <button type="submit" class="px-8 py-3 bg-maroon-700 hover:bg-maroon-800 text-white font-semibold rounded-xl shadow-lg hover:shadow-xl transition-all duration-200 flex items-center space-x-2">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="20" height="20">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                        </svg>
                        <span>Simpan Kelas</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

