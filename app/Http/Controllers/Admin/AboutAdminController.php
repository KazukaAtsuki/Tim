<?php

namespace App\Http\Controllers\Admin;

use App\Models\AboutPage;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;

class AboutAdminController extends Controller
{
    // Menampilkan daftar about pages (opsional)
    public function index()
{
    // Ambil single about (first). Jika belum ada, buat instance dengan default
    $about = AboutPage::first();

    if (!$about) {
        $about = new AboutPage();
        if (method_exists(AboutPage::class, 'getDefault')) {
            $defaultData = AboutPage::getDefault();
            foreach ($defaultData as $key => $value) {
                $about->$key = $value;
            }
        }
    }

    return view('admin.about.index', compact('about'));
}

    // Form edit about page
    public function edit()
    {
        // Ambil about page pertama atau gunakan data baru
        $about = AboutPage::first();

        if (!$about) {
            $about = new AboutPage();
            // Set default values
            $defaultData = AboutPage::getDefault();
            foreach ($defaultData as $key => $value) {
                $about->$key = $value;
            }
        }

        return view('admin.about.edit', compact('about'));
    }

    // Update about page
    public function update(Request $request)
    {
        $validated = $request->validate([
            'hero_title' => 'required|string',
            'hero_description' => 'required|string',
            'hero_image_main' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'hero_image_sm1' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'hero_image_sm2' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'about_badge' => 'required|string|max:100',
            'about_title' => 'required|string|max:255',
            'about_description_1' => 'required|string',
            'about_description_2' => 'required|string',
            'about_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'vision' => 'required|string',
            'mission' => 'nullable|string',
            'is_active' => 'boolean'
        ]);

        // Cari atau buat about page baru
        $about = AboutPage::first();
        if (!$about) {
            $about = new AboutPage();
        }

        // Handle hero_image_main upload
        if ($request->hasFile('hero_image_main')) {
            if ($about->hero_image_main && Storage::disk('public')->exists($about->hero_image_main)) {
                Storage::disk('public')->delete($about->hero_image_main);
            }
            $validated['hero_image_main'] = $request->file('hero_image_main')->store('about/hero', 'public');
        }

        // Handle hero_image_sm1 upload
        if ($request->hasFile('hero_image_sm1')) {
            if ($about->hero_image_sm1 && Storage::disk('public')->exists($about->hero_image_sm1)) {
                Storage::disk('public')->delete($about->hero_image_sm1);
            }
            $validated['hero_image_sm1'] = $request->file('hero_image_sm1')->store('about/hero', 'public');
        }

        // Handle hero_image_sm2 upload
        if ($request->hasFile('hero_image_sm2')) {
            if ($about->hero_image_sm2 && Storage::disk('public')->exists($about->hero_image_sm2)) {
                Storage::disk('public')->delete($about->hero_image_sm2);
            }
            $validated['hero_image_sm2'] = $request->file('hero_image_sm2')->store('about/hero', 'public');
        }

        // Handle about_image upload
        if ($request->hasFile('about_image')) {
            if ($about->about_image && Storage::disk('public')->exists($about->about_image)) {
                Storage::disk('public')->delete($about->about_image);
            }
            $validated['about_image'] = $request->file('about_image')->store('about', 'public');
        }

        // Convert mission dari textarea ke array
        if (!empty($validated['mission'])) {
            $mission = array_filter(array_map('trim', explode("\n", $validated['mission'])));
            $validated['mission'] = array_values($mission);
        } else {
            $validated['mission'] = [];
        }

        // Set is_active
        $validated['is_active'] = $request->has('is_active') ? 1 : 0;

        // Fill dan save
        $about->fill($validated);
        $about->save();

        return redirect()->back()
            ->with('success', 'About Page berhasil diupdate!');
    }
}