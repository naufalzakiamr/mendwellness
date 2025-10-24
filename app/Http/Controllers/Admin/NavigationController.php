<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NavigationItem;
use App\Models\Page;
use Illuminate\Http\Request;

class NavigationController extends Controller
{
    /**
     * Display navigation management dashboard
     */
    public function index()
    {
        $navigationItems = NavigationItem::with('page')->orderBy('sort_order')->get();
        $totalVisible = NavigationItem::where('is_visible', true)->count();
        $totalHidden = NavigationItem::where('is_visible', false)->count();
        
        return view('admin.navigation.index', compact('navigationItems', 'totalVisible', 'totalHidden'));
    }

    /**
     * Show form for creating new navigation item
     */
    public function create()
    {
        $pages = Page::where('is_active', true)->get();
        return view('admin.navigation.create', compact('pages'));
    }

    /**
     * Store new navigation item
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'url' => 'required|string|max:255',
            'type' => 'required|in:static,dynamic,external',
            'page_id' => 'nullable|exists:pages,id',
            'static_page_key' => 'nullable|string|max:100',
            'is_visible' => 'boolean',
            'sort_order' => 'integer|min:0',
            'icon' => 'nullable|string|max:100',
            'target' => 'string|in:_self,_blank'
        ]);

        $validated['is_visible'] = $request->has('is_visible');
        $validated['target'] = $validated['target'] ?? '_self';
        
        // Auto-set sort order if not provided
        if (!isset($validated['sort_order'])) {
            $validated['sort_order'] = NavigationItem::max('sort_order') + 1;
        }

        NavigationItem::create($validated);

        return redirect()->route('admin.navigation.index')
                        ->with('success', 'Menu navigasi berhasil ditambahkan!');
    }

    /**
     * Show form for editing navigation item
     */
    public function edit(NavigationItem $navigationItem)
    {
        $pages = Page::where('is_active', true)->get();
        return view('admin.navigation.edit', compact('navigationItem', 'pages'));
    }

    /**
     * Update navigation item
     */
    public function update(Request $request, NavigationItem $navigationItem)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'url' => 'required|string|max:255',
            'type' => 'required|in:static,dynamic,external',
            'page_id' => 'nullable|exists:pages,id',
            'static_page_key' => 'nullable|string|max:100',
            'is_visible' => 'boolean',
            'sort_order' => 'integer|min:0',
            'icon' => 'nullable|string|max:100',
            'target' => 'string|in:_self,_blank'
        ]);

        $validated['is_visible'] = $request->has('is_visible');
        $validated['target'] = $validated['target'] ?? '_self';

        $navigationItem->update($validated);

        return redirect()->route('admin.navigation.index')
                        ->with('success', 'Menu navigasi berhasil diperbarui!');
    }

    /**
     * Delete navigation item
     */
    public function destroy(NavigationItem $navigationItem)
    {
        $navigationItem->delete();

        return redirect()->route('admin.navigation.index')
                        ->with('success', 'Menu navigasi berhasil dihapus!');
    }

    /**
     * Update navigation order via AJAX
     */
    public function updateOrder(Request $request)
    {
        $items = $request->input('items');
        
        foreach ($items as $index => $itemId) {
            NavigationItem::where('id', $itemId)->update(['sort_order' => $index + 1]);
        }

        return response()->json(['success' => true, 'message' => 'Urutan menu berhasil diperbarui!']);
    }

    /**
     * Toggle visibility via AJAX
     */
    public function toggleVisibility(NavigationItem $navigationItem)
    {
        $navigationItem->update(['is_visible' => !$navigationItem->is_visible]);

        return response()->json([
            'success' => true,
            'is_visible' => $navigationItem->is_visible,
            'message' => $navigationItem->is_visible ? 'Menu ditampilkan' : 'Menu disembunyikan'
        ]);
    }
}
