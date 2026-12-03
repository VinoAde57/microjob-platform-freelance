<?php

namespace App\Http\Controllers;

use App\Http\Requests\JobListingRequest;
use App\Models\JobListing;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class JobListingController extends Controller
{
    public function index(): View
    {
        $jobs = JobListing::with('user')
            ->latest()
            ->paginate(9);

        return view('jobs.index', compact('jobs'));
    }

    public function create(): View
    {
        return view('jobs.create');
    }

    public function store(JobListingRequest $request): RedirectResponse
    {
        $user = $request->user() ?? \App\Models\User::first();

        if (! $user) {
            return back()->withErrors([
                'user_id' => 'Belum ada data pengguna di database. Buat minimal satu user terlebih dahulu.',
            ]);
        }

        $user->jobListings()->create($request->validated());

        return redirect()->route('jobs.index')
            ->with('success', 'Lowongan berhasil dibuat.');
    }

    public function show(JobListing $job): View
    {
        $job->load('user');
        return view('jobs.show', compact('job'));
    }

    public function edit(JobListing $job): View
    {
        Gate::authorize('update', $job);

        return view('jobs.edit', compact('job'));
    }

    public function update(JobListingRequest $request, JobListing $job): RedirectResponse
    {
        Gate::authorize('update', $job);

        $job->update($request->validated());

        return redirect()->route('jobs.show', $job)
            ->with('success', 'Lowongan berhasil diperbarui.');
    }

    public function updateStatus(Request $request, JobListing $job): RedirectResponse
    {
        Gate::authorize('changeStatus', $job);

        $validated = $request->validate([
            'status' => ['required', 'in:draft,open,closed'],
        ]);

        $job->update(['status' => $validated['status']]);

        return back()->with('success', 'Status lowongan berhasil diperbarui.');
    }

    public function archive(JobListing $job): RedirectResponse
    {
        Gate::authorize('delete', $job);

        $job->delete();

        return redirect()->route('jobs.index')
            ->with('success', 'Lowongan berhasil diarsipkan.');
    }

    public function apply(Request $request, JobListing $job): RedirectResponse
    {
        if (! $job->canAcceptApplications()) {
            return back()->withErrors([
                'status' => 'Lowongan ini sudah ditutup atau melewati batas waktu dan tidak menerima lamaran baru.',
            ]);
        }

        return back()->with('success', 'Lamaran berhasil dikirim.');
    }
}