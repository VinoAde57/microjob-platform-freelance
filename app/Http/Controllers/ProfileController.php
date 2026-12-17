<?php

namespace App\Http\Controllers;

use App\Models\Contract;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function show(Request $request): View
    {
        $user =$request->user();
        $skills =$user->workerSkills()->latest()->get();

        $contracts = Contract::query()
            ->where(function ($query) use ($user) {
                $query->where('owner_id',$user->id)
                    ->orWhere('worker_id', $user->id);
            })
            ->with(['jobListing', 'owner', 'worker'])
            ->latest()
            ->get();

        $completedCount =$contracts->where('status', Contract::STATUS_PAID)->count();
        $activeCount =$contracts->where('status', '!=', Contract::STATUS_PAID)->count();
        $recentContracts =$contracts->take(4);

        return view('profile.show', compact(
            'user',
            'skills',
            'completedCount',
            'activeCount',
            'recentContracts'
        ));
    }

    public function update(Request $request): RedirectResponse
    {
        $user =$request->user();

        $validated =$request->validateWithBag('profile', [
            'full_name' => ['required', 'string', 'min:2', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'bio' => ['nullable', 'string', 'max:500'],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'full_name.required' => 'Nama lengkap wajib diisi.',
            'avatar.image' => 'File foto profil harus berupa gambar.',
            'avatar.mimes' => 'Format foto profil harus JPG, PNG, atau WEBP.',
            'avatar.max' => 'Ukuran foto profil maksimal 2 MB.',
        ]);

        if ($request->hasFile('avatar')) {
            if ($user->avatar_path && Storage::disk('public')->exists($user->avatar_path)) {
                Storage::disk('public')->delete($user->avatar_path);
            }

            $user->avatar_path =$request->file('avatar')->store('avatars', 'public');
        }

        $user->name = trim($validated['full_name']);$user->phone = isset($validated['phone']) && trim($validated['phone']) !== ''
            ? trim($validated['phone'])
            : null;
        $user->bio = isset($validated['bio']) && trim($validated['bio']) !== ''
            ? trim($validated['bio'])
            : null;
        $user->save();

        return redirect()->route('profile.show')->with('success', 'Profil berhasil diperbarui.');
    }

    public function destroyAvatar(Request $request): RedirectResponse
    {
        $user =$request->user();

        if ($user->avatar_path && Storage::disk('public')->exists($user->avatar_path)) {
            Storage::disk('public')->delete($user->avatar_path);
        }

        $user->avatar_path = null;
        $user->save();

        return redirect()->route('profile.show')->with('success', 'Foto profil berhasil dihapus.');
    }
}
