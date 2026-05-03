<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Profile;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function edit()
    {
        $profile = Profile::firstOrNew([]);
        return view('admin.profile.edit', compact('profile'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'name'      => 'required|string|max:100',
            'nickname'  => 'required|string|max:50',
            'title'     => 'required|string|max:100',
            'location'  => 'required|string|max:150',
            'email'     => 'required|email|max:150',
            'instagram' => 'nullable|url|max:255',
            'github'    => 'nullable|url|max:255',
            'bio'       => 'nullable|string',
            'photo'     => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('images', 'public');
            $validated['photo'] = $path;
        }

        Profile::updateOrCreate([], $validated);

        return redirect()->route('admin.profile.edit')
            ->with('success', 'Profil berhasil diperbarui!');
    }
}