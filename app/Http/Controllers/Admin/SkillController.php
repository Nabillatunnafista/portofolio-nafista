<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Skill;
use Illuminate\Http\Request;

class SkillController extends Controller
{
    public function index()
    {
        $skills = Skill::orderBy('sort_order')->get();
        return view('admin.skill.index', compact('skills'));
    }

    public function create()
    {
        return view('admin.skill.form', ['skill' => new Skill()]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'       => 'required|string|max:100',
            'sort_order' => 'nullable|integer',
        ]);

        Skill::create($validated);

        return redirect()->route('admin.skill.index')
            ->with('success', 'Keahlian berhasil ditambahkan!');
    }

    public function edit(Skill $skill)
    {
        return view('admin.skill.form', compact('skill'));
    }

    public function update(Request $request, Skill $skill)
    {
        $validated = $request->validate([
            'name'       => 'required|string|max:100',
            'sort_order' => 'nullable|integer',
        ]);

        $skill->update($validated);

        return redirect()->route('admin.skill.index')
            ->with('success', 'Keahlian berhasil diperbarui!');
    }

    public function destroy(Skill $skill)
    {
        $skill->delete();
        return redirect()->route('admin.skill.index')
            ->with('success', 'Keahlian berhasil dihapus!');
    }
}