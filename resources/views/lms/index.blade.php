@extends('layouts.app')

@section('title', 'LMS Kampus Scalable — Gudang Materi & Tugas')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <header class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 pb-6 border-b border-slate-200">
        <div>
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-violet-100 text-violet-900">
                Paket D — LMS Sederhana • Docker Swarm & Nextcloud
            </span>
            <h1 class="mt-2 text-2xl sm:text-3xl font-bold text-slate-900">LMS Kampus Scalable</h1>
            <p class="text-sm text-slate-600">Portal Pembelajaran Multi-Replica & Gudang Distribusi Materi Kuliah (UTS/UAS)</p>
        </div>
        <div class="flex flex-col sm:items-end gap-1.5 text-xs">
            <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg bg-slate-900 text-white font-mono">
                Replica ID: {{ $hostname }}
            </span>
            <a href="{{ $nextcloudUrl }}" target="_blank" rel="noopener" class="text-violet-700 font-semibold hover:underline">
                Portal Nextcloud: {{ $nextcloudUrl }} &rarr;
            </a>
        </div>
    </header>

    <!-- Integrasi Folder Nextcloud -->
    <section class="mt-8 grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm flex flex-col justify-between">
            <div>
                <span class="text-xs font-semibold uppercase tracking-wide text-violet-600">Gudang Modul • Read & Download</span>
                <h2 class="mt-1 text-xl font-bold text-slate-900">Folder Materi_Kuliah</h2>
                <p class="mt-2 text-sm text-slate-600">Unduh modul perkuliahan, slide pertemuan, dan kisi-kisi UTS/UAS yang diunggah oleh <code class="font-mono text-xs bg-slate-100 px-1.5 py-0.5 rounded">dosen_cloud</code>.</p>
            </div>
            <div class="mt-5">
                <a href="{{ $materiUrl }}" target="_blank" rel="noopener"
                   class="inline-flex items-center px-5 py-2.5 rounded-xl bg-violet-600 hover:bg-violet-700 text-white text-sm font-semibold">
                    Buka Materi_Kuliah di Nextcloud &rarr;
                </a>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm flex flex-col justify-between">
            <div>
                <span class="text-xs font-semibold uppercase tracking-wide text-emerald-600">File Drop • Unggah Tugas</span>
                <h2 class="mt-1 text-xl font-bold text-slate-900">Folder Pengumpulan_Tugas</h2>
                <p class="mt-2 text-sm text-slate-600">Unggah berkas tugas praktikum atau lembar jawaban UTS/UAS menggunakan akun <code class="font-mono text-xs bg-slate-100 px-1.5 py-0.5 rounded">mahasiswa_01</code>.</p>
            </div>
            <div class="mt-5">
                <a href="{{ $tugasUrl }}" target="_blank" rel="noopener"
                   class="inline-flex items-center px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold">
                    Unggah ke Pengumpulan_Tugas &rarr;
                </a>
            </div>
        </div>
    </section>

    <!-- Daftar Mata Kuliah -->
    <section class="mt-8 bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
            <div>
                <h2 class="text-lg font-semibold text-slate-900">Daftar Mata Kuliah Semester Ini ({{ $courses->count() }})</h2>
                <p class="text-xs text-slate-500">Halaman ini stateless dan dioptimalkan untuk pengujian beban tinggi (500 req / 50 concurrency)</p>
            </div>
            <a href="{{ route('lms.api.courses') }}" target="_blank" class="text-xs font-mono text-violet-700 hover:underline">GET /api/courses</a>
        </div>
        <div class="divide-y divide-slate-100">
            @foreach ($courses as $course)
                <div class="p-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4 hover:bg-slate-50">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="font-mono text-xs font-bold text-violet-700 bg-violet-50 px-2.5 py-0.5 rounded">{{ $course->code }}</span>
                            <span class="text-xs font-medium text-emerald-700 bg-emerald-50 px-2.5 py-0.5 rounded-full">{{ $course->exam_status }}</span>
                        </div>
                        <h3 class="mt-2 text-base font-bold text-slate-900">{{ $course->title }}</h3>
                        <p class="mt-1 text-sm text-slate-600">{{ $course->description }}</p>
                        <p class="mt-1 text-xs text-slate-500">Dosen: <code class="font-mono">{{ $course->lecturer }}</code> • Jadwal: {{ $course->schedule }}</p>
                    </div>
                    <div class="flex flex-wrap gap-2 shrink-0">
                        <a href="{{ $materiUrl }}" target="_blank" rel="noopener"
                           class="px-3.5 py-2 rounded-lg border border-slate-300 hover:bg-slate-100 text-xs font-semibold text-slate-800">
                            Modul
                        </a>
                        <a href="{{ $tugasUrl }}" target="_blank" rel="noopener"
                           class="px-3.5 py-2 rounded-lg bg-slate-900 hover:bg-slate-800 text-xs font-semibold text-white">
                            Kumpul Tugas
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
</div>
@endsection
