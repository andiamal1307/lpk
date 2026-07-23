<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Module;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ModuleController extends Controller
{
    public function index()
    {
        $modules = Module::with('category')->latest()->get();
        return view('admin.modules.index', compact('modules'));
    }

    public function create()
    {
        $categories = Category::where('is_active', true)->orderBy('name')->get();
        return view('admin.modules.form', ['module' => null, 'categories' => $categories]);
    }

    public function store(Request $request)
    {
        $data = $this->validateModule($request);
        $data['slug']      = Str::slug($data['title']);
        $data['is_active'] = $request->boolean('is_active', true);

        Module::create($data);

        return redirect()->route('admin.modules.index')
            ->with('success', 'Modul berhasil ditambahkan.');
    }

    public function edit(Module $module)
    {
        $categories = Category::where('is_active', true)->orderBy('name')->get();
        return view('admin.modules.form', compact('module', 'categories'));
    }

    public function update(Request $request, Module $module)
    {
        $data = $this->validateModule($request);
        $data['slug']      = Str::slug($data['title']);
        $data['is_active'] = $request->boolean('is_active', true);

        $module->update($data);

        return redirect()->route('admin.modules.index')
            ->with('success', 'Modul berhasil diperbarui.');
    }

    public function destroy(Module $module)
    {
        $module->delete();
        return back()->with('success', 'Modul berhasil dihapus.');
    }

    private function validateModule(Request $request): array
    {
        return $request->validate([
            'category_id'         => 'required|exists:categories,id',
            'title'               => 'required|string|max:200',
            'tag'                 => 'required|in:violet,teal,pink,amber',
            'badge'               => 'nullable|in:Best Seller,Terlaris,Baru',
            'level'               => 'required|in:Pemula,Menengah,Lanjutan',
            'icon'                => 'nullable|string|max:10',
            'description'         => 'required|string',
            'price'               => 'required|integer|min:0',
            'price_original'      => 'required|integer|min:0',
            'duration_hours'      => 'nullable|integer|min:0',
            'video_count'         => 'nullable|integer|min:0',
            'student_count'       => 'nullable|integer|min:0',
            'instructor_name'     => 'nullable|string|max:100',
            'instructor_role'     => 'nullable|string|max:100',
            'rating'              => 'nullable|numeric|min:0|max:5',
            'rating_count'        => 'nullable|integer|min:0',
            'thumbnail_gradient'  => 'nullable|string|max:200',
        ]);
    }
}
