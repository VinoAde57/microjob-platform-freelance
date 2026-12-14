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

        $contracts = Contract::with(['jobListing', 'owner', 'worker'])
            ->where(function ($query) use ($userId) {
                $query->where('owner_id', $userId)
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
    // Memeriksa hak akses pengguna terhadap kontrak
    $this->authorize('view', $contract);

    // Mengambil data pekerjaan, owner, worker, dan lamaran
    $contract->load(['jobListing', 'owner', 'worker', 'application']);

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
            'status' => Contract::STATUS_SUBMITTED,
            'review_status' => 'pending_review',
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

    /**
     * Owner memeriksa hasil pekerjaan dan memilih menyetujui atau meminta revisi.
     */

/**
 * Owner memeriksa hasil pekerjaan dan memilih menyetujui atau meminta revisi.
 */
public function reviewDeliverable(Request $request, Contract $contract)
{
    // 1. Memastikan hanya owner kontrak yang boleh melakukan review.
    $ownerId = $contract->owner_id
        ?? $contract->client_id
        ?? $contract->jobListing?->user_id;

    abort_unless(
        (int) Auth::id() === (int) $ownerId,
        403,
        'Hanya owner kontrak ini yang dapat mereview hasil pekerjaan.'
    );

    // 2. Memastikan hasil pekerjaan sudah dikirim dan menunggu review.
    abort_unless(
        $contract->status === Contract::STATUS_SUBMITTED
        && $contract->review_status === 'pending_review',
        422,
        'Hasil pekerjaan belum tersedia untuk direview.'
    );

    // 3. Memvalidasi keputusan owner.
    $validated = $request->validate([
        'decision' => ['required', 'in:approve,revise'],
        'revision_notes' => ['nullable', 'string', 'max:5000'],
    ]);

    // 4. Catatan wajib diisi jika owner meminta revisi.
    if (
        $validated['decision'] === 'revise'
        && empty(trim($validated['revision_notes'] ?? ''))
    ) {
        return back()
            ->withInput()
            ->withErrors([
                'revision_notes' => 'Tuliskan catatan revisi agar pekerja mengetahui bagian yang perlu diperbaiki.',
            ]);
    }

    // 5. Jika owner menyetujui hasil pekerjaan.
    if ($validated['decision'] === 'approve') {
        $contract->update([
            'review_status' => 'approved',
            'revision_notes' => null,
            'reviewed_at' => now(),
            'approved_at' => now(),
            'completed_at' => now(),
            'status' => Contract::STATUS_APPROVED,
        ]);

        return redirect()
            ->route('contracts.show', $contract)
            ->with('success', 'Hasil pekerjaan berhasil disetujui oleh owner.');
    }

    // 6. Jika owner meminta revisi.
    $contract->update([
        'review_status' => 'revision_requested',
        'revision_notes' => $validated['revision_notes'],
        'reviewed_at' => now(),
        'status' => Contract::STATUS_REVISION_REQUESTED,
    ]);

    return redirect()
        ->route('contracts.show', $contract)
        ->with('success', 'Permintaan revisi berhasil dikirimkan kepada pekerja.');
}

/**
 * Worker memperbaiki dan mengirim ulang hasil revisi yang diminta oleh owner.
 */
public function resubmitDeliverable(Request $request, Contract $contract)
{
    // 1. Memastikan hanya worker pada kontrak ini yang boleh mengirim ulang.
    $workerId = $contract->worker_id
        ?? $contract->application?->user_id;

    abort_unless(
        (int) Auth::id() === (int) $workerId,
        403,
        'Hanya worker pada kontrak ini yang dapat mengirim ulang hasil revisi.'
    );

    // 2. Memastikan owner benar-benar sudah meminta revisi.
    abort_unless(
        $contract->status === Contract::STATUS_REVISION_REQUESTED
        && $contract->review_status === 'revision_requested',
        422,
        'Hasil pekerjaan hanya dapat dikirim ulang jika owner meminta revisi.'
    );

    // 3. Memvalidasi file, tautan, dan catatan hasil revisi.
    $validated = $request->validate([
        'deliverable_file' => ['nullable', 'file', 'max:20480'],
        'deliverable_url' => ['nullable', 'url', 'max:500'],
        'deliverable_notes' => ['nullable', 'string', 'max:5000'],
    ]);

    // 4. Memastikan minimal ada hasil pekerjaan yang tersedia.
    $hasExistingDeliverable = ! empty($contract->deliverable_file_path)
        || ! empty($contract->deliverable_url)
        || ! empty($contract->deliverable_notes);

    if (
        ! $hasExistingDeliverable
        && ! $request->hasFile('deliverable_file')
        && empty($validated['deliverable_url'])
        && empty(trim($validated['deliverable_notes'] ?? ''))
    ) {
        return back()
            ->withInput()
            ->withErrors([
                'deliverable' => 'Isi minimal salah satu: unggah file perbaikan, tautan baru, atau catatan revisi.',
            ]);
    }

    // 5. Menyiapkan data hasil revisi terbaru.
    $data = [
        'deliverable_url' => $validated['deliverable_url'] ?? $contract->deliverable_url,
        'deliverable_notes' => $validated['deliverable_notes'] ?? $contract->deliverable_notes,
        'submitted_at' => now(),
        'status' => Contract::STATUS_SUBMITTED,
        'review_status' => 'pending_review',
    ];

    // 6. Mengganti file lama jika worker mengunggah file revisi baru.
    if ($request->hasFile('deliverable_file')) {
        if (
            ! empty($contract->deliverable_file_path)
            && Storage::disk('public')->exists($contract->deliverable_file_path)
        ) {
            Storage::disk('public')->delete($contract->deliverable_file_path);
        }

        $file = $request->file('deliverable_file');

        $data['deliverable_file_path'] = $file->store('deliverables', 'public');
        $data['deliverable_file_name'] = $file->getClientOriginalName();
    }

    // 7. Menyimpan hasil revisi dan mengembalikan status ke menunggu review.
    $contract->update($data);

    return redirect()
        ->route('contracts.show', $contract)
        ->with('success', 'Hasil revisi berhasil dikirim ulang kepada owner untuk diperiksa kembali.');
}
}
