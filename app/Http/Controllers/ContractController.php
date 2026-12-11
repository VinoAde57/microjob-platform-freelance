<?php

namespace App\Http\Controllers;

use App\Models\Contract;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ContractController extends Controller
{
    /**
     * Menampilkan daftar pekerjaan aktif milik user (sebagai pemberi kerja maupun pekerja).
     */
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

    /**
     * Menampilkan detail kontrak pekerjaan.
     */
    public function show(Contract $contract)
    {
        $userId = Auth::id();

        abort_unless(
            $contract->client_id === $userId || $contract->worker_id === $userId,
            403,
            'Anda tidak memiliki akses ke kontrak ini.'
        );

        $contract->load(['jobListing', 'client', 'worker', 'application']);

        return view('contracts.show', compact('contract'));
    }
}