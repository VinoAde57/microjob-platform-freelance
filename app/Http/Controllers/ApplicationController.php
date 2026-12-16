<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreApplicationRequest;
use App\Models\Application;
use App\Models\Contract;
use App\Models\JobListing;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class ApplicationController extends Controller
{
    /**
     * Mengirim lamaran pekerjaan.
     */
    public function store(
        StoreApplicationRequest $request,
        JobListing $job
    ): RedirectResponse {
        $user = $request->user();

        if (! $user) {
            return back()->withErrors([
                'auth' => 'Silakan login terlebih dahulu untuk melamar pekerjaan.',
            ]);
        }

        if ($job->user_id === $user->id) {
            return back()->withErrors([
                'owner' => 'Anda tidak dapat melamar lowongan yang Anda buat sendiri.',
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

    /**
     * Menampilkan daftar lamaran milik worker.
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        $applications = Application::with([
            'jobListing' => fn ($query) => $query->withTrashed(),
        ])
            ->where('user_id', $user?->id)
            ->latest()
            ->paginate(10);

        return view('applications.index', compact('applications'));
    }

    /**
     * Menarik lamaran pekerjaan.
     */
    public function withdraw(
        Request $request,
        Application $application
    ): RedirectResponse {
        $user = $request->user();

        Gate::forUser($user)->authorize('withdraw', $application);

        $application->update([
            'status' => Application::STATUS_WITHDRAWN,
        ]);

        return back()->with('success', 'Lamaran berhasil ditarik.');
    }

    /**
     * Menampilkan daftar pelamar milik owner.
     */
    public function applicants(
        Request $request,
        JobListing $job
    ): View {
        $user = $request->user();

        Gate::forUser($user)->authorize('update', $job);

        $applications = Application::with('user')
            ->where('job_listing_id', $job->id)
            ->latest()
            ->paginate(10);

        return view('applications.applicants', compact(
            'job',
            'applications'
        ));
    }

    /**
     * Menampilkan profil worker kepada owner.
     */
    public function workerProfile(
        Request $request,
        JobListing $job,
        Application $application
    ): View {
        $user = $request->user();

        Gate::forUser($user)->authorize('update', $job);

        abort_unless(
            (int) $application->job_listing_id === (int) $job->id,
            404
        );

        $application->load(['user.workerSkills']);

        $worker = $application->user;

        return view(
            'applications.worker-profile',
            compact('job', 'worker')
        );
    }

    /**
     * Menerima atau menolak lamaran.
     *
     * Jika diterima:
     * 1. Status lamaran menjadi accepted.
     * 2. Kontrak otomatis dibuat.
     * 3. Lamaran pending lainnya otomatis ditolak.
     */
    public function decide(
        Request $request,
        Application $application
    ): RedirectResponse {
        $user = $request->user();

        Gate::forUser($user)->authorize('decide', $application);

        $validated = $request->validate([
            'status' => ['required', 'in:accepted,rejected'],
        ]);

        $result = DB::transaction(function () use (
            $application,
            $validated
        ) {
            // Mengunci lowongan agar tidak terjadi penerimaan
            // dua lamaran secara bersamaan.
            $job = JobListing::withTrashed()
                ->whereKey($application->job_listing_id)
                ->lockForUpdate()
                ->firstOrFail();

            // Mengambil ulang lamaran dengan penguncian.
            $currentApplication = Application::whereKey($application->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Lamaran harus masih berstatus pending.
            if (
                $currentApplication->status !==
                Application::STATUS_PENDING
            ) {
                return false;
            }

            if ($validated['status'] === Application::STATUS_ACCEPTED) {

                // Cek apakah lowongan sudah memiliki kontrak.
                $existingContract = Contract::where(
                    'job_listing_id',
                    $job->id
                )->exists();

                if ($existingContract) {
                    return false;
                }

                // Pastikan data kesepakatan tersedia.
                if ($job->budget === null || $job->deadline === null) {
                    throw new \RuntimeException(
                        'Budget atau deadline lowongan belum tersedia.'
                    );
                }

                // Mengubah status lamaran menjadi accepted.
                $currentApplication->update([
                    'status' => Application::STATUS_ACCEPTED,
                ]);

                // Membuat kontrak otomatis.
                Contract::create([
                    'application_id' => $currentApplication->id,
                    'job_listing_id' => $job->id,
                    'owner_id' => $job->user_id,
                    'worker_id' => $currentApplication->user_id,
                    'amount' => $job->budget,
                    'deadline' => $job->deadline,
                    'status' => Contract::STATUS_ACTIVE,
                ]);

                // Menolak seluruh lamaran pending lainnya
                // pada lowongan yang sama.
                Application::where('job_listing_id', $job->id)
                    ->where('id', '!=', $currentApplication->id)
                    ->where(
                        'status',
                        Application::STATUS_PENDING
                    )
                    ->update([
                        'status' => Application::STATUS_REJECTED,
                    ]);

            } else {

                // Jika owner memilih menolak lamaran.
                $currentApplication->update([
                    'status' => Application::STATUS_REJECTED,
                ]);
            }

            return true;
        });

        if (! $result) {
            return back()->withErrors([
                'application' => 'Lamaran sudah diproses atau lowongan sudah memiliki kontrak.',
            ]);
        }

        $message = $validated['status'] === Application::STATUS_ACCEPTED
            ? 'Lamaran berhasil diterima. Kontrak otomatis dibuat dan lamaran lainnya ditolak.'
            : 'Lamaran berhasil ditolak.';

        return back()->with('success', $message);
    }
}