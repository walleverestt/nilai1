@extends('layouts.app')

@section('content')
<div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="w-full max-w-3xl">
        <div class="mb-8 text-center">
            <h1 class="text-3xl font-semibold text-gray-900">Edit Kelas</h1>
            <p class="mt-2 text-gray-600">Perbarui atribut kelas dengan tampilan yang lebih rapi dan jelas.</p>
        </div>

        <div class="bg-white border border-maroon-100 shadow-xl rounded-3xl overflow-hidden">
            <div class="px-6 py-8 sm:px-10">
                <div class="mb-6 text-sm text-gray-500">
                    Kelas saat ini: <span class="font-semibold text-gray-900">{{ $grade->name }}</span>
                </div>

                @if (session('success'))
                    <div class="mb-6 rounded-2xl bg-green-50 border border-green-200 p-4 text-sm text-green-800">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-6 rounded-2xl bg-red-50 border border-red-200 p-4 text-sm text-red-800">
                        <p class="font-semibold">Ada kesalahan:</p>
                        <ul class="mt-2 list-disc list-inside space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('grades.update', $grade->id) }}">
                    @csrf
                    @method('PUT')

                    <div class="grid gap-6">
                        <div>
                            <label for="name" class="block text-sm font-semibold text-gray-900 mb-2">Nama Kelas</label>
                            <x-text-input id="name" name="name" type="text" class="w-full bg-white border border-maroon-200 text-gray-900 focus:border-maroon-500 focus:ring-maroon-500 rounded-2xl" value="{{ old('name', $grade->name) }}" required autocomplete="name" placeholder="Contoh: XII IPA 1" />
                            <x-input-error :messages="$errors->get('name')" class="mt-2" />
                        </div>

                        <div>
                            <label for="capacity" class="block text-sm font-semibold text-gray-900 mb-2">Kapasitas Siswa</label>
                            <x-text-input id="capacity" name="capacity" type="number" min="1" class="w-full bg-white border border-maroon-200 text-gray-900 focus:border-maroon-500 focus:ring-maroon-500 rounded-2xl" value="{{ old('capacity', $grade->capacity) }}" required autocomplete="capacity" placeholder="Contoh: 36" />
                            <x-input-error :messages="$errors->get('capacity')" class="mt-2" />
                            <p class="mt-2 text-sm text-gray-500">Jumlah maksimal siswa dalam kelas ini.</p>
                        </div>

                        <div>
                            <label for="term" class="block text-sm font-semibold text-gray-900 mb-2">Semester / Term</label>
                            <x-text-input id="term" name="term" type="text" class="w-full bg-white border border-maroon-200 text-gray-900 focus:border-maroon-500 focus:ring-maroon-500 rounded-2xl" value="{{ old('term', $grade->term) }}" required autocomplete="term" placeholder="Contoh: Ganjil 2024/2025" />
                            <x-input-error :messages="$errors->get('term')" class="mt-2" />
                        </div>
                    </div>

                    <div class="mt-10 flex flex-col gap-3 sm:flex-row sm:justify-end sm:items-center">
                        <a href="{{ route('grades.index') }}" class="inline-flex justify-center rounded-2xl border border-maroon-200 bg-maroon-50 px-8 py-3 text-sm font-semibold text-maroon-900 transition hover:bg-maroon-100">
                            Batal
                        </a>
                        <button type="submit" class="inline-flex justify-center rounded-2xl bg-maroon-700 px-8 py-3 text-sm font-semibold text-white shadow-lg shadow-maroon-600/10 transition hover:bg-maroon-800">
                            Update Kelas
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

