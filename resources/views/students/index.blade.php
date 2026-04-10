@extends('layouts.app')

@section('content')
<div class="p-8">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Kelola Siswa</h1>
        <a href="{{ route('students.create') }}" class="bg-maroon-700 hover:bg-maroon-800 text-white px-6 py-3 rounded-xl font-semibold shadow-lg hover:shadow-xl transition-all duration-200">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="20" height="20" class="inline-block ms-2">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Tambah Siswa
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-xl border border-maroon-200 overflow-hidden">
        <div class="p-6 border-b border-maroon-200">
            <h2 class="text-xl font-semibold text-gray-900">Daftar Siswa</h2>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-maroon-50">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-900 uppercase tracking-wider">NIS</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-900 uppercase tracking-wider">Nama</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-900 uppercase tracking-wider">Gender</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-900 uppercase tracking-wider">Kelas</th>
                        <th class="px-6 py-4 text-right text-xs font-bold text-gray-900 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-maroon-200">
                    @forelse($students as $student)
                    <tr class="hover:bg-maroon-50 transition-colors">
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $student->nis }}</td>
                        <td class="px-6 py-4 font-semibold text-gray-900">{{ $student->name }}</td>
                        <td class="px-6 py-4 text-gray-700">{{ $student->gender == 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                        <td class="px-6 py-4">
                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-maroon-100 text-maroon-800">
                                {{ $student->grade->name ?? 'N/A' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right space-x-2">
                            <a href="{{ route('students.edit', $student) }}" class="inline-flex items-center px-3 py-2 bg-maroon-600 hover:bg-maroon-700 text-white text-sm font-medium rounded-lg transition-all duration-200">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="16" height="16" class="shrink-0">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                </svg>
                                Edit
                            </a>
                            <form action="{{ route('students.destroy', $student) }}" method="POST" class="inline" onsubmit="return confirm('Yakin hapus siswa {{ $student->name }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="inline-flex items-center px-3 py-2 bg-red-600 hover:bg-red-700 text-white text-sm font-medium rounded-lg transition-all duration-200">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="16" height="16" class="shrink-0">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="48" height="48" class="mx-auto mb-4 text-gray-400">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                            </svg>
                            <p class="text-lg font-medium">Belum ada data siswa</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="px-6 py-4 bg-maroon-50 border-t border-maroon-200">
            {{ $students->links() }}
        </div>
    </div>
</div>
@endsection
