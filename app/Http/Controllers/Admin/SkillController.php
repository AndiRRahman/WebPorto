<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Skill;
use App\Models\SkillCategory;
use Illuminate\Http\Request;

class SkillController extends Controller
{
    public function index()
    {
        $skills = Skill::with('skillCategory')->get();
        return view('admin.skills.index', compact('skills'));
    }

    public function create()
    {
        return view('admin.skills.form', ['skill' => new Skill()]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'nullable|string|max:100',
            'percentage' => 'required|integer|min:0|max:100',
            'icon' => 'nullable|string',
        ]);

        Skill::create([
            'name' => $validated['name'],
            'skill_category_id' => SkillCategory::resolveId($validated['category'] ?? null),
            'percentage' => $validated['percentage'],
            'icon' => $validated['icon'] ?? null,
        ]);

        return redirect()->route('skills.index')->with('success', 'Skill created successfully.');
    }

    public function edit(Skill $skill)
    {
        return view('admin.skills.form', compact('skill'));
    }

    public function update(Request $request, Skill $skill)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'nullable|string|max:100',
            'percentage' => 'required|integer|min:0|max:100',
            'icon' => 'nullable|string',
        ]);

        $skill->update([
            'name' => $validated['name'],
            'skill_category_id' => SkillCategory::resolveId($validated['category'] ?? null),
            'percentage' => $validated['percentage'],
            'icon' => $validated['icon'] ?? null,
        ]);

        return redirect()->route('skills.index')->with('success', 'Skill updated successfully.');
    }

    public function destroy(Skill $skill)
    {
        $skill->delete();
        return redirect()->route('skills.index')->with('success', 'Skill deleted successfully.');
    }
}
