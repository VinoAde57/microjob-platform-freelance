<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreWorkerSkillRequest;
use App\Models\User;
use App\Models\WorkerSkill;
use Illuminate\Database\Eloquent\Relations\HasMany;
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

    public function directory(): View
    {
        $workers = User::query()
            ->whereHas('workerSkills')
            ->with(['workerSkills' => fn (HasMany $query) => $query->orderBy('name')])
            ->orderBy('name')
            ->paginate(12);

        return view('worker.skills.directory', compact('workers'));
    }

    public function show(User $worker): View
    {
        $worker->load(['workerSkills' => fn (HasMany $query) => $query->orderBy('name')]);

        return view('worker.skills.show', compact('worker'));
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
            'portfolio_url' => $request->validated('portfolio_url') ?: null,
        ]);

        return redirect()->route('worker.skills.index')->with('success', 'Keahlian berhasil ditambahkan.');
    }

    public function edit(Request $request, WorkerSkill $skill): View
    {
        $this->authorizeOwnership($request, $skill);

        return view('worker.skills.edit', compact('skill'));
    }

    public function update(StoreWorkerSkillRequest $request, WorkerSkill $skill): RedirectResponse
    {
        $name = trim($request->validated('name'));

        $skill->update([
            'name' => $name,
            'skill_key' => mb_strtolower($name),
            'portfolio_url' => $request->validated('portfolio_url') ?: null,
        ]);

        return redirect()->route('worker.skills.index')->with('success', 'Keahlian berhasil diperbarui.');
    }

    public function destroy(Request $request, WorkerSkill $skill): RedirectResponse
    {
        $this->authorizeOwnership($request, $skill);
        $skill->delete();

        return redirect()->route('worker.skills.index')->with('success', 'Keahlian berhasil dihapus.');
    }

    private function authorizeOwnership(Request $request, WorkerSkill $skill): void
    {
        $user = $request->user() ?? User::first();

        abort_unless($user && (int) $skill->user_id === (int) $user->id, 403);
    }
}
