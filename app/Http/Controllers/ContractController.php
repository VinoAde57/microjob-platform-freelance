<?php

namespace App\Http\Controllers;

use App\Models\Contract;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ContractController extends Controller
{
    use AuthorizesRequests;

    public function index(Request $request)
    {
        $userId = Auth::id();
        $status = $request->query('status', 'active');

        $contracts = Contract::with(['jobListing', 'client', 'worker'])
            ->where(function ($query) use ($userId) {
                $query->where('client_id', $userId)
                      ->orWhere('worker_id', $userId);
            })
            ->when($status !== 'all', function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->latest()
            ->paginate(10);

        return view('contracts.index', compact('contracts', 'status'));
    }

    public function show(Contract $contract)
    {
        // Hanya owner dan worker yang terlibat pada kontrak ini yang diizinkan
        $this->authorize('view', $contract);

        $contract->load(['jobListing', 'client', 'worker', 'application']);

        return view('contracts.show', compact('contract'));
    }
    /**
     * Worker menyerahkan hasil pekerjaan (file, tautan, atau catatan).
     */
    public function submitDeliverable(Request $request, Contract $contract)
    {
        $workerId = $contract->worker_id ?? $contract->application?->user_id;
        abort_unless((int) Auth::id() === (int) $workerId, 403, 'Hanya pekerja pada kontrak ini yang dapat mengirim hasil pekerjaan.');

        $validated = $request->validate([
            'deliverable_file' => ['nullable', 'file', 'max:20480'], // maks 20 MB
            'deliverable_url' => ['nullable', 'url', 'max:500'],
            'deliverable_notes' => ['nullable', 'string', 'max:5000'],
        ]);

        if (
            ! $request->hasFile('deliverable_file')
            && empty($validated['deliverable_url'])
            && empty(trim($validated['deliverable_notes'] ?? ''))
        ) {
            return back()
                ->withInput()
                ->withErrors([
                    'deliverable' => 'Isi minimal salah satu: unggah file, masukkan tautan, atau tulis catatan hasil pekerjaan.',
                ]);
        }

        $data = [
            'deliverable_url' => $validated['deliverable_url'] ?? $contract->deliverable_url,
            'deliverable_notes' => $validated['deliverable_notes'] ?? $contract->deliverable_notes,
            'submitted_at' => now(),
        ];

        if ($request->hasFile('deliverable_file')) {
            if (! empty($contract->deliverable_file_path) && Storage::disk('public')->exists($contract->deliverable_file_path)) {
                Storage::disk('public')->delete($contract->deliverable_file_path);
            }

            $file = $request->file('deliverable_file');
            $data['deliverable_file_path'] = $file->store('deliverables', 'public');
            $data['deliverable_file_name'] = $file->getClientOriginalName();
        }

        $contract->update($data);

        return redirect()
            ->route('contracts.show', $contract)
            ->with('success', 'Hasil pekerjaan berhasil diserahkan.');
    }
}