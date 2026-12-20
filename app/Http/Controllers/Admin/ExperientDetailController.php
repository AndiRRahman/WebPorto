<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Experient;
use Illuminate\Http\Request;

class ExperientDetailController extends Controller
{
    public function edit(Experient $experient)
    {
        $experient->load('blocks');
        $layoutData = $experient->layoutData();

        return view('admin.experients.builder', compact('experient', 'layoutData'));
    }

    public function update(Request $request, Experient $experient)
    {
        $validated = $request->validate([
            'layout_data' => 'required|json',
        ]);

        $rows = json_decode($validated['layout_data'], true);
        $experient->syncLayoutBlocks(is_array($rows) ? $rows : []);

        return redirect()->route('experients.index')->with('success', 'Project layout saved successfully.');
    }
}
