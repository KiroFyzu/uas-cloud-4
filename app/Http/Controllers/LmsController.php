<?php

namespace App\Http\Controllers;

use Illuminate\Routing\Controller;
use App\Models\Course;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

class LmsController extends Controller
{
    public function index(): Response
    {
        $hostname = gethostname() ?: 'lms-replica';

        return response()
            ->view('lms.index', [
                'courses' => Course::orderBy('code')->get(),
                'hostname' => $hostname,
                'nextcloudUrl' => config('services.nextcloud.url'),
                'materiUrl' => config('services.nextcloud.materi_url'),
                'tugasUrl' => config('services.nextcloud.tugas_url'),
            ])
            ->header('X-Replica-Host', $hostname);
    }

    public function coursesApi(): JsonResponse
    {
        $hostname = gethostname() ?: 'lms-replica';

        return response()
            ->json([
                'service' => 'paket-d-lms',
                'replica' => $hostname,
                'count' => Course::count(),
                'courses' => Course::orderBy('code')->get(),
            ])
            ->header('X-Replica-Host', $hostname);
    }

    public function health(): JsonResponse
    {
        $hostname = gethostname() ?: 'lms-replica';

        return response()
            ->json([
                'service' => 'paket-d-lms',
                'status' => 'ok',
                'replica' => $hostname,
                'nextcloud_url' => config('services.nextcloud.url'),
                'timestamp' => now()->toIso8601String(),
            ])
            ->header('X-Replica-Host', $hostname);
    }
}
