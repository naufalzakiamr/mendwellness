<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StaticPageContent;
use Illuminate\Http\Request;

class StaticPageController extends Controller
{
    /**
     * Show static page editor for specific page
     */
    public function edit($pageKey)
    {
        $pageContent = StaticPageContent::getByPageKey($pageKey);
        
        if (!$pageContent) {
            // Create default content if not exists
            $pageContent = $this->createDefaultContent($pageKey);
        }

        return view('admin.static-pages.edit', compact('pageContent', 'pageKey'));
    }

    /**
     * Update static page content
     */
    public function update(Request $request, $pageKey)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'hero_title' => 'nullable|string|max:255',
            'hero_subtitle' => 'nullable|string|max:500',
            'hero_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'seo_keywords' => 'nullable|string|max:500',
            'is_active' => 'boolean',
            'sections' => 'nullable|array',
            'sections.*.title' => 'nullable|string|max:255',
            'sections.*.description' => 'nullable|string',
            'sections.*.image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $pageContent = StaticPageContent::getByPageKey($pageKey);
        
        if (!$pageContent) {
            $pageContent = new StaticPageContent();
            $pageContent->page_key = $pageKey;
        }

        // Handle hero image upload
        if ($request->hasFile('hero_image')) {
            // Delete old hero image if exists
            if ($pageContent->hero_image && file_exists(public_path($pageContent->hero_image))) {
                unlink(public_path($pageContent->hero_image));
            }
            
            $heroImage = $request->file('hero_image');
            $heroImageName = time() . '_hero_' . $heroImage->getClientOriginalName();
            $heroImage->move(public_path('uploads/static-pages'), $heroImageName);
            $validated['hero_image'] = 'uploads/static-pages/' . $heroImageName;
        }

        // Process content sections
        $contentSections = [];
        if ($request->has('sections')) {
            foreach ($request->sections as $index => $section) {
                if (!empty($section['title']) || !empty($section['description'])) {
                    $sectionData = [
                        'title' => $section['title'] ?? '',
                        'description' => $section['description'] ?? '',
                        'image' => $section['existing_image'] ?? null
                    ];

                    // Handle section image upload
                    if ($request->hasFile("sections.{$index}.image")) {
                        // Delete old section image if exists
                        if (!empty($section['existing_image']) && file_exists(public_path($section['existing_image']))) {
                            unlink(public_path($section['existing_image']));
                        }
                        
                        $sectionImage = $request->file("sections.{$index}.image");
                        $sectionImageName = time() . '_section_' . $index . '_' . $sectionImage->getClientOriginalName();
                        $sectionImage->move(public_path('uploads/static-pages'), $sectionImageName);
                        $sectionData['image'] = 'uploads/static-pages/' . $sectionImageName;
                    }

                    $contentSections[] = $sectionData;
                }
            }
        }

        $validated['content_sections'] = $contentSections;
        $validated['is_active'] = $request->has('is_active');

        $pageContent->fill($validated);
        $pageContent->save();

        return redirect()->route('admin.static-pages.edit', $pageKey)
                        ->with('success', 'Konten halaman berhasil diperbarui!');
    }

    /**
     * Create default content for a page key
     */
    private function createDefaultContent($pageKey)
    {
        $defaults = [
            'home' => [
                'title' => 'Beranda - Mend Wellness Clinic',
                'hero_title' => 'Selamat Datang di Mend Wellness Clinic',
                'hero_subtitle' => 'Kesehatan Anda adalah prioritas utama kami.',
            ],
            'about' => [
                'title' => 'Tentang Kami - Mend Wellness Clinic',
                'hero_title' => 'Tentang Mend Wellness Clinic',
                'hero_subtitle' => 'Mengenal lebih dekat klinik kami.',
            ],
            'services' => [
                'title' => 'Layanan - Mend Wellness Clinic',
                'hero_title' => 'Layanan Kesehatan Kami',
                'hero_subtitle' => 'Berbagai layanan kesehatan terlengkap.',
            ],
            'clinic' => [
                'title' => 'Klinik Kami - Mend Wellness Clinic',
                'hero_title' => 'Fasilitas Klinik',
                'hero_subtitle' => 'Fasilitas modern untuk kenyamanan Anda.',
            ],
            'contact' => [
                'title' => 'Kontak - Mend Wellness Clinic',
                'hero_title' => 'Hubungi Kami',
                'hero_subtitle' => 'Kami siap melayani Anda.',
            ]
        ];

        $defaultData = $defaults[$pageKey] ?? [
            'title' => ucfirst($pageKey) . ' - Mend Wellness Clinic',
            'hero_title' => ucfirst($pageKey),
            'hero_subtitle' => 'Konten halaman ' . $pageKey,
        ];

        $pageContent = StaticPageContent::create(array_merge($defaultData, [
            'page_key' => $pageKey,
            'meta_description' => 'Halaman ' . $pageKey . ' Mend Wellness Clinic',
            'content_sections' => [],
            'is_active' => true
        ]));

        return $pageContent;
    }
}
