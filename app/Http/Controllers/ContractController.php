<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Contract;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ContractController extends Controller
{
    /** Pastikan: yang login = pemilik lowongan, lamaran accepted, dan lowongan belum punya kontrak. */
    private function authorizeCreate(Request $request, Application $application): void
    {
        $job = $application->jobListing; // lowongan yang diarsipkan -> null

        abort_unless(
            $job
            && $request->user()->id === $job->user_id
            && $application->status === Application::STATUS_ACCEPTED
            && ! Contract::where('job_listing_id', $job->id)->exists(),
            403
        );
    }

    public function create(Request $request, Application $application): View
    {
        $this->authorizeCreate($request, $application);

        $job = $application->jobListing;

        return view('contracts.create', compact('application', 'job'));
    }

    public function store(Request $request, Application $application): RedirectResponse
    {
        $this->authorizeCreate($request, $application);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'scope' => ['required', 'string', 'max:5000'],
            'amount' => ['required', 'numeric', 'min:1'],
            'deadline' => ['required', 'date', 'after_or_equal:today'],
        ]);

        $job = $application->jobListing;

        $contract = DB::transaction(function () use ($application, $job, $data, $request) {
            $contract = Contract::create($data + [
                'job_listing_id' => $job->id,
                'application_id' => $application->id,
                'owner_id' => $request->user()->id,
                'worker_id' => $application->user_id,
            ]);

            // Lamaran lain untuk lowongan ini yang masih aktif otomatis ditolak.
            Application::where('job_listing_id', $job->id)
                ->where('id', '!=', $application->id)
                ->whereIn('status', [Application::STATUS_PENDING, Application::STATUS_ACCEPTED])
                ->update(['status' => Application::STATUS_REJECTED]);

            // Lowongan ditutup agar tidak ada lamaran baru.
            $job->update(['status' => 'closed']);

            return $contract;
        });

        return redirect()->route('contracts.show', $contract)
            ->with('success', 'Kontrak berhasil dibuat. Lamaran lain otomatis ditolak.');
    }

    public function show(Request $request, Contract $contract): View
    {
        $userId = $request->user()->id;
        abort_unless($userId === $contract->owner_id || $userId === $contract->worker_id, 403);

        $contract->load(['jobListing', 'owner', 'worker']);

        return view('contracts.show', compact('contract'));
    }
}