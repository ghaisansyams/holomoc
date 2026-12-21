<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Section;
use App\Support\Cms;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

/** The intro text and picture at the top of a section page or a category page. */
class PageHeaderController extends Controller
{
    private function find(string $type, int $id)
    {
        abort_unless(in_array($type, ['section', 'category'], true), 404);

        return $type === 'section' ? Section::findOrFail($id) : Category::with('section')->findOrFail($id);
    }

    public function edit(string $type, int $id)
    {
        $row = $this->find($type, $id);
        $url = $type === 'section' ? url('/' . $row->slug) : url('/' . $row->section->slug . '/' . $row->slug);

        return view('admin.page-header', ['type' => $type, 'row' => $row, 'url' => $url, 'image' => $row->image ? Cms::img($row->image) : null]);
    }

    public function update(Request $request, string $type, int $id)
    {
        $row = $this->find($type, $id);
        $data = $request->validate([
            'description' => 'nullable|string|max:1000',
            'image' => 'nullable|string|max:500',
        ]);
        $row->description = $data['description'] ?? null ?: null;
        if ($request->has('image')) $row->image = $data['image'] ?: null;
        $row->save();
        Cache::forget('nav_sections');
        Cache::forget('footer_sections');

        return redirect()->route('admin.header.edit', [$type, $id])->with('success', 'Saved. The page now shows the new text and picture.');
    }
}
