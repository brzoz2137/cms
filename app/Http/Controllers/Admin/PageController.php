<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\Http\Request;

class PageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
public function index()
{
    $pages = Page::all();
    return view('admin.pages.index', compact('pages'));
}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
    return view('admin.pages.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
    $data = $request->validate([
        'title' => 'nullable|string',
        'content' => 'nullable|string',
    ]);

    // slug tworzony automatycznie (np. "o-nas")
    $data['slug'] = \Str::slug($data['title'] ?? 'strona');

    Page::create($data);

    return redirect()->route('admin.pages.index')->with('status', 'Dodano stronę!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Page $page)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Page $page)
    {
   return view('admin.pages.edit', compact('page'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Page $page)
    {
    $page->update($request->validate([
        'title' => 'nullable|string',
        'content' => 'nullable|string',
    ]));

    return redirect()->route('admin.pages.index')->with('status','Zaktualizowano!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Page $page)
    {
        //
    }
}
