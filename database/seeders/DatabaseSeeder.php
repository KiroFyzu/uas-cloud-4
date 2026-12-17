<?php

namespace Database\Seeders;

use App\Models\Course;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (Course::count() > 0) {
            return;
        }

        $courses = [
            [
                'code' => 'IF-401',
                'title' => 'Komputasi Awan & Container Orchestration',
                'lecturer' => 'dosen_cloud',
                'schedule' => 'Senin, 08:00 - 10:30 WIB',
                'description' => 'Arsitektur Docker Swarm, replikasi layanan, load balancing, stress testing, dan integrasi Nextcloud.',
                'exam_status' => 'Minggu UAS Aktif',
            ],
            [
                'code' => 'IF-305',
                'title' => 'Jaringan Komputer & SDN',
                'lecturer' => 'dosen_cloud',
                'schedule' => 'Rabu, 13:00 - 15:30 WIB',
                'description' => 'Konfigurasi jaringan Linux Netplan, routing privat, dan Software-Defined Networking.',
                'exam_status' => 'Modul Tersedia',
            ],
            [
                'code' => 'IF-408',
                'title' => 'Sistem Terdistribusi & High Availability',
                'lecturer' => 'dosen_cloud',
                'schedule' => 'Jumat, 09:00 - 11:30 WIB',
                'description' => 'Desain sistem tahan gagal (self-healing), horizontal scaling, dan evaluasi performa RPS/latency.',
                'exam_status' => 'Pengumpulan Tugas Dibuka',
            ],
        ];

        foreach ($courses as $course) {
            Course::create($course);
        }
    }
}
