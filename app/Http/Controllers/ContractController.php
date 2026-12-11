<?php

namespace App\Http\Controllers;

use App\Models\Contract;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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
}