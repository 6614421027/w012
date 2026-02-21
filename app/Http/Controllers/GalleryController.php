<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    public function index()
    {
        $galleries = Gallery::all();
        return view('Gallery.index', compact('galleries'));
    }

    public function create()
    {
        return view('Gallery.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
        ]);

        Gallery::create($request->post());

        return redirect()->route('Gallery.index')->with('success', 'Gallery has been added');
    }

    public function edit(Gallery $Gallery)
    {
        return view('Gallery.edit', compact('Gallery'));
    }

    public function update(Request $request, Gallery $Gallery)
    {
        $request->validate([
            'name' => 'required',
        ]);

        $Gallery->fill($request->post())->save();

        return redirect()->route('Gallery.index')->with('success', 'Gallery has been updated');
    }

    public function destroy(Gallery $Gallery)
    {
        $Gallery->delete();
        return redirect()->route('Gallery.index')->with('success', 'Gallery has been deleted');
    }

    public function show(Gallery $Gallery)
    {
        return view('Gallery.show', compact('Gallery'));
    }
}
