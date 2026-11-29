<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Skill;
use Illuminate\Support\Facades\Cache;

class SkillController extends Controller
{
    public function index()
    {
        $skills = Cache::remember('portfolio.skills', 3600, function () {
            return Skill::orderBy('name')->get();
        });

        return view('skills.index', compact('skills'));
    }

    public function create()
    {
        return view('skills.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'       => 'required|string|max:255',
            'percentage' => 'required|numeric|min:0|max:100',
        ], [
            'name.required'       => 'Nama skill wajib diisi.',
            'name.max'            => 'Nama skill maksimal 255 karakter.',
            'percentage.required' => 'Persentase skill wajib diisi.',
            'percentage.numeric'  => 'Persentase harus berupa angka.',
            'percentage.min'      => 'Persentase minimal 0.',
            'percentage.max'      => 'Persentase maksimal 100.',
        ]);

        Skill::create($validated);

        Cache::forget('portfolio.skills');

        return redirect()->route('post.skills.index')->with('success', 'Skill baru berhasil ditambahkan!');
    }

    public function edit(Skill $skill)
    {
        return view('skills.edit', compact('skill'));
    }

    public function update(Request $request, Skill $skill)
    {
        $validated = $request->validate([
            'name'       => 'required|string|max:255',
            'percentage' => 'required|numeric|min:0|max:100',
        ], [
            'name.required'       => 'Nama skill wajib diisi.',
            'name.max'            => 'Nama skill maksimal 255 karakter.',
            'percentage.required' => 'Persentase skill wajib diisi.',
            'percentage.numeric'  => 'Persentase harus berupa angka.',
            'percentage.min'      => 'Persentase minimal 0.',
            'percentage.max'      => 'Persentase maksimal 100.',
        ]);

        $skill->update($validated);

        Cache::forget('portfolio.skills');

        return redirect()->route('post.skills.index')->with('success', 'Skill berhasil diperbarui!');
    }

    public function destroy(Skill $skill)
    {
        $skill->delete();

        Cache::forget('portfolio.skills');

        return redirect()->route('post.skills.index')->with('success', 'Skill berhasil dihapus!');
    }
}