<?php

namespace App\Http\Controllers;

use App\Models\Page;
use Illuminate\Http\Request;

class PageController extends Controller
{
    /**
     * Display the specified page by slug
     */
    public function show($slug)
    {
        $page = Page::findBySlug($slug);
        
        if (!$page) {
            abort(404);
        }

        return view('pages.show', compact('page'));
    }
}