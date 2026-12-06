<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HeroSlide;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class HeroSlideController extends Controller
{
    /**
     * Show all hero slides.
     */
    public function index()
    {
        $slides = HeroSlide::orderBy('position')->paginate(10);

        return view('admin.hero-slides.index', compact('slides'));
    }

    /**
     * Show create form.
     */
    public function create()
    {
        return view('admin.hero-slides.create');
    }

    /**
     * Store new slide.
     */
    public function store(Request $request)
    {
        $data = $this->validateData($request);
        $data['is_active'] = $request->boolean('is_active');
        $data['position'] = $data['position'] ?? 0;

        // Prioritas: image_url > image upload
        if ($request->filled('image_url')) {
            $data['image_url'] = $request->input('image_url');
            $data['image_path'] = null;
        } elseif ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('hero-slides', 'public');
            $data['image_url'] = null;
        }

        HeroSlide::create($data);

        return redirect()->route('admin.hero-slides.index')->with('success', 'Slide berhasil ditambahkan');
    }

    /**
     * Show edit form.
     */
    public function edit(HeroSlide $hero_slide)
    {
        return view('admin.hero-slides.edit', [
            'slide' => $hero_slide,
        ]);
    }

    /**
     * Update slide.
     */
    public function update(Request $request, HeroSlide $hero_slide)
    {
        $data = $this->validateData($request, $hero_slide->id);
        $data['is_active'] = $request->boolean('is_active');
        $data['position'] = $data['position'] ?? 0;

        if ($request->filled('image_url')) {
            $data['image_url'] = $request->input('image_url');
            $data['image_path'] = null;
        } elseif ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('hero-slides', 'public');
            $data['image_url'] = null;
        }

        $hero_slide->update($data);

        return redirect()->route('admin.hero-slides.index')->with('success', 'Slide berhasil diperbarui');
    }

    /**
     * Delete slide.
     */
    public function destroy(HeroSlide $hero_slide)
    {
        if ($hero_slide->image_path) {
            Storage::disk('public')->delete($hero_slide->image_path);
        }

        $hero_slide->delete();

        return redirect()->route('admin.hero-slides.index')->with('success', 'Slide berhasil dihapus');
    }

    /**
     * Validate incoming data.
     */
    protected function validateData(Request $request, ?int $id = null): array
    {
        return $request->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'cta_label' => 'nullable|string|max:100',
            'cta_url' => 'nullable|string|max:255',
            'position' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:4096',
            'image_url' => 'nullable|url',
        ]);
    }
}

