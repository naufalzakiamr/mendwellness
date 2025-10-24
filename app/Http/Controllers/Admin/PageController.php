<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PageController extends Controller
{
    /**
     * Display a listing of pages
     */
    public function index()
    {
        $pages = Page::orderBy('sort_order')->orderBy('created_at', 'desc')->get();
        return view('admin.pages.index', compact('pages'));
    }

    /**
     * Show the form for creating a new page
     */
    public function create()
    {
        return view('admin.pages.create-advanced');
    }

    /**
     * Store a newly created page
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'meta_description' => 'nullable|string|max:255',
            'hero_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_active' => 'boolean',
            'show_in_navigation' => 'boolean',
            'sort_order' => 'integer|min:0',
            'sections' => 'nullable|array',
            'sections.*.title' => 'nullable|string|max:255',
            'sections.*.description' => 'nullable|string',
            'sections.*.image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        // Generate slug from title
        $validated['slug'] = Page::generateSlug($validated['title']);
        
        // Set checkbox values
        $validated['is_active'] = $request->has('is_active');
        $validated['show_in_navigation'] = $request->has('show_in_navigation');
        
        // Handle hero image upload
        if ($request->hasFile('hero_image')) {
            $heroImage = $request->file('hero_image');
            $heroImageName = time() . '_hero_' . $heroImage->getClientOriginalName();
            $heroImage->move(public_path('uploads/pages'), $heroImageName);
            $validated['hero_image'] = 'uploads/pages/' . $heroImageName;
        }

        // Process content sections
        $contentSections = [];
        if ($request->has('sections')) {
            foreach ($request->sections as $index => $section) {
                if (!empty($section['title']) || !empty($section['description'])) {
                    $sectionData = [
                        'title' => $section['title'] ?? '',
                        'description' => $section['description'] ?? '',
                        'image' => null
                    ];

                    // Handle section image upload
                    if ($request->hasFile("sections.{$index}.image")) {
                        $sectionImage = $request->file("sections.{$index}.image");
                        $sectionImageName = time() . '_section_' . $index . '_' . $sectionImage->getClientOriginalName();
                        $sectionImage->move(public_path('uploads/pages'), $sectionImageName);
                        $sectionData['image'] = 'uploads/pages/' . $sectionImageName;
                    }

                    $contentSections[] = $sectionData;
                }
            }
        }

        $validated['content_sections'] = $contentSections;
        
        // Generate basic content from sections for backward compatibility
        $content = '';
        foreach ($contentSections as $section) {
            if (!empty($section['title'])) {
                $content .= '<h3>' . $section['title'] . '</h3>';
            }
            if (!empty($section['description'])) {
                $content .= '<p>' . nl2br($section['description']) . '</p>';
            }
        }
        $validated['content'] = $content ?: '<p>Konten halaman</p>';

        $page = Page::create($validated);

        // Pesan sukses yang berbeda berdasarkan pengaturan navigasi
        if ($validated['show_in_navigation']) {
            $message = '✅ Halaman "' . $page->title . '" berhasil ditambahkan dan sudah muncul di menu navigasi website!';
        } else {
            $message = '📄 Halaman "' . $page->title . '" berhasil ditambahkan. Halaman ini tidak akan muncul di menu navigasi.';
        }

        return redirect()->route('admin.pages.index')
                        ->with([
                            'success' => $message,
                            'page_url' => '/pages/' . $page->slug,
                            'page_title' => $page->title,
                            'show_in_nav' => $validated['show_in_navigation'],
                            'page_created' => true
                        ]);
    }

    /**
     * Show the form for editing the specified page
     */
    public function edit(Page $page)
    {
        return view('admin.pages.edit-advanced', compact('page'));
    }

    /**
     * Update the specified page
     */
    public function update(Request $request, Page $page)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'meta_description' => 'nullable|string|max:255',
            'hero_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_active' => 'boolean',
            'show_in_navigation' => 'boolean',
            'sort_order' => 'integer|min:0',
            'sections' => 'nullable|array',
            'sections.*.title' => 'nullable|string|max:255',
            'sections.*.description' => 'nullable|string',
            'sections.*.image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'sections.*.existing_image' => 'nullable|string'
        ]);

        // Update slug if title changed
        if ($page->title !== $validated['title']) {
            $validated['slug'] = Page::generateSlug($validated['title']);
        }

        // Set checkbox values
        $validated['is_active'] = $request->has('is_active');
        $validated['show_in_navigation'] = $request->has('show_in_navigation');
        
        // Handle hero image upload
        if ($request->hasFile('hero_image')) {
            // Delete old hero image if exists
            if ($page->hero_image && file_exists(public_path($page->hero_image))) {
                unlink(public_path($page->hero_image));
            }
            
            $heroImage = $request->file('hero_image');
            $heroImageName = time() . '_hero_' . $heroImage->getClientOriginalName();
            $heroImage->move(public_path('uploads/pages'), $heroImageName);
            $validated['hero_image'] = 'uploads/pages/' . $heroImageName;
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
                        $sectionImage->move(public_path('uploads/pages'), $sectionImageName);
                        $sectionData['image'] = 'uploads/pages/' . $sectionImageName;
                    }

                    $contentSections[] = $sectionData;
                }
            }
        }

        $validated['content_sections'] = $contentSections;
        
        // Generate basic content from sections for backward compatibility
        $content = '';
        foreach ($contentSections as $section) {
            if (!empty($section['title'])) {
                $content .= '<h3>' . $section['title'] . '</h3>';
            }
            if (!empty($section['description'])) {
                $content .= '<p>' . nl2br($section['description']) . '</p>';
            }
        }
        $validated['content'] = $content ?: '<p>Konten halaman</p>';

        $page->update($validated);

        // Pesan sukses yang berbeda berdasarkan pengaturan navigasi
        if ($validated['show_in_navigation']) {
            $message = '✅ Halaman "' . $page->title . '" berhasil diperbarui dan muncul di menu navigasi!';
        } else {
            $message = '📄 Halaman "' . $page->title . '" berhasil diperbarui. Halaman ini tidak akan muncul di menu navigasi.';
        }

        return redirect()->route('admin.pages.index')
                        ->with([
                            'success' => $message,
                            'page_url' => '/pages/' . $page->slug,
                            'page_title' => $page->title,
                            'show_in_nav' => $validated['show_in_navigation'],
                            'page_updated' => true
                        ]);
    }

    /**
     * Remove the specified page
     */
    public function destroy(Page $page)
    {
        $page->delete();

        return redirect()->route('admin.pages.index')
                        ->with('success', 'Halaman berhasil dihapus!');
    }
}