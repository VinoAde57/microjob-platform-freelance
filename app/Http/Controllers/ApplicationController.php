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

    public function index(\Illuminate\Http\Request $request): \Illuminate\Contracts\View\View
    {
        // Sementara: kalau belum ada login, pakai user pertama (pola yang sama dengan store() di JobListingController). Hapus saat login sudah ada.
        $user = $request->user() ?? \App\Models\User::first();

        $applications = Application::with(['jobListing' => fn ($query) => $query->withTrashed()])
            ->where('user_id', $user?->id)
            ->latest()
            ->paginate(10);

        return view('applications.index', compact('applications'));
    }

    public function withdraw(\Illuminate\Http\Request $request, Application $application): \Illuminate\Http\RedirectResponse
    {
        // Sementara: kalau belum ada login, pakai user pertama. Hapus saat login sudah ada.
        $user = $request->user() ?? \App\Models\User::first();

        \Illuminate\Support\Facades\Gate::forUser($user)->authorize('withdraw', $application);

        $application->update(['status' => Application::STATUS_WITHDRAWN]);

        return back()->with('success', 'Lamaran berhasil ditarik.');
    }

    public function applicants(\Illuminate\Http\Request $request, JobListing $job): \Illuminate\Contracts\View\View
    {
        // Sementara: kalau belum ada login, pakai user pertama. Hapus saat login sudah ada.
        $user = $request->user() ?? \App\Models\User::first();

        // Hanya pemilik lowongan yang boleh melihat pelamar (memakai aturan 'update' dari JobListingPolicy).
        \Illuminate\Support\Facades\Gate::forUser($user)->authorize('update', $job);

        $applications = Application::with('user')
            ->where('job_listing_id', $job->id)
            ->latest()
            ->paginate(10);

        return view('applications.applicants', compact('job', 'applications'));
    }

    public function workerProfile(\Illuminate\Http\Request $request, JobListing $job, Application $application): \Illuminate\Contracts\View\View
    {
        $user = $request->user() ?? \App\Models\User::first();
        \Illuminate\Support\Facades\Gate::forUser($user)->authorize('update', $job);

        abort_unless((int) $application->job_listing_id === (int) $job->id, 404);

        $application->load(['user.workerSkills']);
        $worker = $application->user;

        return view('applications.worker-profile', compact('job', 'worker'));
    }

    public function decide(\Illuminate\Http\Request $request, Application $application): \Illuminate\Http\RedirectResponse
    {
        // Sementara: kalau belum ada login, pakai user pertama. Hapus saat login sudah ada.
        $user = $request->user() ?? \App\Models\User::first();

        \Illuminate\Support\Facades\Gate::forUser($user)->authorize('decide', $application);

        $validated = $request->validate([
            'status' => ['required', 'in:accepted,rejected'],
        ]);

        $application->update(['status' => $validated['status']]);

        $message = $validated['status'] === Application::STATUS_ACCEPTED
            ? 'Lamaran berhasil diterima.'
            : 'Lamaran berhasil ditolak.';

        return back()->with('success', $message);
    }
}
