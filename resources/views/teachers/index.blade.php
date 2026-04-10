@extends('layouts.app')

@section('content')
<div class="p-8">
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Kelola Guru</h1>
            <p class="text-gray-600">Daftar guru dan riwayat pengajar</p>
        </div>
        <a href="{{ route('teachers.create') }}" class="bg-maroon-800 hover:bg-maroon-700 text-white px-6 py-3 rounded-xl font-semibold shadow-lg transition-all duration-200">
            Tambah Guru
        </a>
    </div>

    <div class="bg-white rounded-3xl shadow-xl border border-maroon-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-maroon-50">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-900 uppercase tracking-wider">NIP</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-900 uppercase tracking-wider">Nama</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-900 uppercase tracking-wider">JK</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-900 uppercase tracking-wider">Telepon</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-900 uppercase tracking-wider">Foto</th>
                        <th class="px-6 py-4 text-right text-xs font-bold text-gray-900 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-maroon-200">
                    @forelse($teachers as $teacher)
                    <tr class="hover:bg-maroon-50 transition-colors">
                        <td class="px-6 py-4 text-gray-700">{{ $teacher->nip }}</td>
                        <td class="px-6 py-4 font-semibold text-gray-900">{{ $teacher->nama }}</td>
                        <td class="px-6 py-4 text-gray-700">{{ $teacher->jk == 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                        <td class="px-6 py-4 text-gray-700">{{ $teacher->telepon }}</td>
                        <td class="px-6 py-4">
                            @if($teacher->foto)
                                <img src="{{ asset('storage/' . $teacher->foto) }}" alt="Foto {{ $teacher->nama }}" class="h-12 w-12 rounded-full object-cover" />
                            @else
                                <span class="text-sm text-gray-500">Tidak ada</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right space-x-2">
                            <a href="{{ route('teachers.edit', $teacher) }}" class="inline-flex items-center px-3 py-2 bg-maroon-600 hover:bg-maroon-700 text-white text-sm font-medium rounded-lg transition-all duration-200">
                                Edit
                            </a>
                            <form action="{{ route('teachers.destroy', $teacher) }}" method="POST" class="inline" onsubmit="return confirm('Yakin hapus guru {{ $teacher->nama }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="inline-flex items-center px-3 py-2 bg-red-600 hover:bg-red-700 text-white text-sm font-medium rounded-lg transition-all duration-200">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                            Belum ada guru.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-6 py-4 bg-maroon-50 border-t border-maroon-200">
            {{ $teachers->links() }}
        </div>
    </div>
</div>
@endsection
