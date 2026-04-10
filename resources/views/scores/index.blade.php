@extends('layouts.app')

@section('content')
<div class="p-8">
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Kelola Nilai</h1>
            <p class="text-gray-600">Input nilai siswa berdasarkan mapel dan guru.</p>
        </div>
        <a href="{{ route('scores.create') }}" class="bg-maroon-800 hover:bg-maroon-700 text-white px-6 py-3 rounded-xl font-semibold shadow-lg transition-all duration-200">
            Tambah Nilai
        </a>
    </div>

    <div class="bg-white rounded-3xl shadow-xl border border-maroon-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-maroon-50">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-900 uppercase tracking-wider">Siswa</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-900 uppercase tracking-wider">Mapel</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-900 uppercase tracking-wider">Guru</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-900 uppercase tracking-wider">Nilai</th>
                        <th class="px-6 py-4 text-right text-xs font-bold text-gray-900 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-maroon-200">
                    @forelse($scores as $score)
                    <tr class="hover:bg-maroon-50 transition-colors">
                        <td class="px-6 py-4 text-gray-700">{{ $score->student->name ?? 'N/A' }}</td>
                        <td class="px-6 py-4 text-gray-700">{{ $score->subject->nama_mapel ?? 'N/A' }}</td>
                        <td class="px-6 py-4 text-gray-700">{{ $score->teacher->nama ?? 'N/A' }}</td>
                        <td class="px-6 py-4 font-semibold text-gray-900">{{ $score->nilai }}</td>
                        <td class="px-6 py-4 text-right space-x-2">
                            <a href="{{ route('scores.edit', $score) }}" class="inline-flex items-center px-3 py-2 bg-maroon-600 hover:bg-maroon-700 text-white text-sm font-medium rounded-lg transition-all duration-200">
                                Edit
                            </a>
                            <form action="{{ route('scores.destroy', $score) }}" method="POST" class="inline" onsubmit="return confirm('Yakin hapus nilai ini?')">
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
                        <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                            Belum ada nilai yang dimasukkan.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-6 py-4 bg-maroon-50 border-t border-maroon-200">
            {{ $scores->links() }}
        </div>
    </div>
</div>
@endsection
