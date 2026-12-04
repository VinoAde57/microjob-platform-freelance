<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreApplicationRequest;
use App\Models\Application;
use App\Models\JobListing;
use Illuminate\Http\RedirectResponse;

class ApplicationController extends Controller
{
    public function store(StoreApplicationRequest $request, JobListing $job): RedirectResponse
    {
        $user = $request->user();

        if (! $user) {
            return back()->withErrors([
                'auth' => 'Silakan login terlebih dahulu untuk melamar pekerjaan.',
            ]);
        }

        if (! $job->canAcceptApplications()) {
            return back()->withErrors([
                'status' => 'Lowongan ini sudah ditutup atau melewati batas waktu dan tidak menerima lamaran baru.',
            ]);
        }

        $alreadyApplied = Application::where('job_listing_id', $job->id)
            ->where('user_id', $user->id)
            ->exists();

        if ($alreadyApplied) {
            return back()->withErrors([
                'application' => 'Anda sudah pernah melamar lowongan ini.',
            ]);
        }

        Application::create([
            'job_listing_id' => $job->id,
            'user_id' => $user->id,
            'message' => $request->validated()['message'] ?? null,
            'status' => Application::STATUS_PENDING,
        ]);

        return back()->with('success', 'Lamaran berhasil dikirim.');
    }
}
