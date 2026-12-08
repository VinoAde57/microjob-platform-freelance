<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreWorkerSkillRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WorkerSkillController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user() ?? User::first();
        $skills = $user?->workerSkills()->latest()->get() ?? collect();

        return view('worker.skills.index', compact('skills', 'user'));
    }

    public function store(StoreWorkerSkillRequest $request): RedirectResponse
    {
        $user = $request->user() ?? User::first();

        if (! $user) {
            return back()->withErrors([
                'user_id' => 'Belum ada data pengguna di database. Buat minimal satu user terlebih dahulu.',
            ]);
        }

        $name = trim($request->validated('name'));

        $user->workerSkills()->create([
            'name' => $name,
            'skill_key' => mb_strtolower($name),
        ]);

        return redirect()->route('worker.skills.index')->with('success', 'Keahlian berhasil ditambahkan.');
    }
}
