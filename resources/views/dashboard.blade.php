@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-8 mb-12">
            <!-- Students Card -->
            <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-xl border border-[#1a0000] p-8 hover:shadow-2xl hover:-translate-y-1 transition-all duration-300">
                <div class="flex items-center">
                    <div class="p-4 bg-maroon-100 rounded-xl">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="24" height="24" class="text-[#1a0000]">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                    </div>
                    <div class="ms-6">
                        <p class="text-4xl font-bold text-gray-900 mb-1">{{ $studentCount ?? \App\Models\Student::count() }}</p>
                        <p class="text-lg font-semibold text-gray-600">Total Siswa</p>
                    </div>
                </div>
            </div>

            <!-- Teachers Card -->
            <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-xl border border-[#1a0000] p-8 hover:shadow-2xl hover:-translate-y-1 transition-all duration-300">
                <div class="flex items-center">
                    <div class="p-4 bg-maroon-100 rounded-xl">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="24" height="24" class="text-[#1a0000]">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                    </div>
                    <div class="ms-6">
                        <p class="text-4xl font-bold text-gray-900 mb-1">{{ $teacherCount ?? \App\Models\Teacher::count() }}</p>
                        <p class="text-lg font-semibold text-gray-600">Total Guru</p>
                    </div>
                </div>
            </div>

            <!-- Grades Card -->
            <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-xl border border-[#1a0000] p-8 hover:shadow-2xl hover:-translate-y-1 transition-all duration-300">
                <div class="flex items-center">
                    <div class="p-4 bg-maroon-100 rounded-xl">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="24" height="24" class="text-[#1a0000]">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16M14 7h3m0 0v3m0-3h-3m-4 0H7m4 10v-3m0 3h3m-3 0H7"/>
                        </svg>
                    </div>
                    <div class="ms-6">
                        <p class="text-4xl font-bold text-gray-900 mb-1">{{ $gradeCount ?? \App\Models\Grade::count() }}</p>
                        <p class="text-lg font-semibold text-gray-600">Total Kelas</p>
                    </div>
                </div>
            </div>

            <!-- Subjects Card -->
            <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-xl border border-[#1a0000] p-8 hover:shadow-2xl hover:-translate-y-1 transition-all duration-300">
                <div class="flex items-center">
                    <div class="p-4 bg-maroon-100 rounded-xl">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="24" height="24" class="text-[#1a0000]">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 2 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 2 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 2 6.253v13"/>
                        </svg>
                    </div>
                    <div class="ms-6">
                        <p class="text-4xl font-bold text-gray-900 mb-1">{{ $subjectCount ?? \App\Models\Subject::count() }}</p>
                        <p class="text-lg font-semibold text-gray-600">Total Mapel</p>
                    </div>
                </div>
            </div>

            <!-- Scores Card -->
            <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-xl border border-[#1a0000] p-8 hover:shadow-2xl hover:-translate-y-1 transition-all duration-300">
                <div class="flex items-center">
                    <div class="p-4 bg-maroon-100 rounded-xl">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="24" height="24" class="text-[#1a0000]">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2v5a2 2 0 002 2h2a2 2 0 002-2v-5c0-1.105-1.343-2-3-2zm0-4a4 4 0 110 8 4 4 0 010-8z"/>
                        </svg>
                    </div>
                    <div class="ms-6">
                        <p class="text-4xl font-bold text-gray-900 mb-1">{{ $scoreCount ?? \App\Models\Score::count() }}</p>
                        <p class="text-lg font-semibold text-gray-600">Total Nilai</p>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="text-center text-gray-500 py-12">
            <h2 class="text-3xl font-bold text-gray-900 mb-4">Selamat Datang di Sistem Manajemen Nilai</h2>
            <p class="text-xl max-w-2xl mx-auto">Klik menu sidebar untuk mengelola data kelas, siswa, guru, dan mata pelajaran. Data dummy sudah tersedia dari seeder.</p>
        </div>
    </div>
</div>
@endsection
