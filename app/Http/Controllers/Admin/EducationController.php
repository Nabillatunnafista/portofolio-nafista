<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Education;
use Illuminate\Http\Request;

class EducationController extends Controller
{
    public function index()
    {
        $educations = Education::orderBy('sort_order')->get();
        return view('admin.education.index', compact('educations'));
    }

    public function create()
    {
        return view('admin.education.form', ['education' => new Education()]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'year'        => 'required|string|max:50',
            'institution' => 'required|string|max:200',
            'major'       => 'required|string|max:200',
            'sort_order'  => 'nullable|integer',
        ]);

        Education::create($validated);

        return redirect()->route('admin.education.index')
            ->with('success', 'Data pendidikan berhasil ditambahkan!');
    }

    public function edit(Education $education)
    {
        return view('admin.education.form', compact('education'));
    }

    public function update(Request $request, Education $education)
    {
        $validated = $request->validate([
            'year'        => 'required|string|max:50',
            'institution' => 'required|string|max:200',
            'major'       => 'required|string|max:200',
            'sort_order'  => 'nullable|integer',
        ]);

        $education->update($validated);

        return redirect()->route('admin.education.index')
            ->with('success', 'Data pendidikan berhasil diperbarui!');
    }

    public function destroy(Education $education)
    {
        $education->delete();
        return redirect()->route('admin.education.index')
            ->with('success', 'Data pendidikan berhasil dihapus!');
    }
}