@extends('layouts.app')

@section('content')
<div class="p-8">
    <div class="flex justify-between items-start mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Tugas Guru ke Mata Pelajaran</h1>
            <p class="text-gray-600">Lihat dan kelola penugasan guru pada mata pelajaran.</p>
        </div>
        <a href="{{ route('subject-teachers.create') }}" class="px-6 py-3 bg-[#1a0000] hover:bg-[#330000] text-white rounded-xl font-semibold shadow-lg transition-all duration-200">
            Tambah Penugasan
        </a>
    </div>

    @if(session('success'))
        <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-xl text-green-700">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-3xl shadow-xl border border-[#1a0000] overflow-hidden">
        <div class="p-6">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-[#1a0000]">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-white">Mata Pelajaran</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-white">Guru</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-white">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($subjects as $subject)
                        @foreach($subject->teachers as $teacher)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $subject->nama_mapel }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $teacher->nama }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    <form action="{{ route('subject-teachers.destroy', ['subject' => $subject->id, 'teacher' => $teacher->id]) }}" method="POST" onsubmit="return confirm('Hapus penugasan ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-4 py-2 rounded-xl bg-[#8B0000] hover:bg-[#5F0000] text-white font-semibold">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
