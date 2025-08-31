<?php

namespace App\Http\Controllers;

use App\Models\Landmark;
use Illuminate\Http\Request;

class LandmarkController extends Controller
{
    public function index()
    {
        $landmarks = Landmark::all();
        return view('landmarks.index', compact('landmarks'));
    }

    public function create()
    {
        return view('landmarks.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'            => 'required|string|max:255',
            'description'     => 'nullable|string',
            'main_image'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'gallery.*'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'price'           => 'nullable|numeric',
            'duration'        => 'nullable|integer',
            'travel_time'     => 'nullable|integer',
            'google_place_id' => 'nullable|string|max:255',
        ]);

        if ($request->hasFile('main_image')) {
            $data['main_image'] = $request->file('main_image')->store('landmarks', 'public');
        }

        if ($request->hasFile('gallery')) {
            $galleryPaths = [];
            foreach ($request->file('gallery') as $file) {
                $galleryPaths[] = $file->store('landmarks/gallery', 'public');
            }
            $data['gallery'] = $galleryPaths;
        }

        Landmark::create($data);

        return redirect()->route('landmarks.index')->with('success', 'ღირსშესანიშნაობა დაემატა წარმატებით');
    }

    public function edit(Landmark $landmark)
    {
        return view('landmarks.edit', compact('landmark'));
    }

    public function update(Request $request, Landmark $landmark)
    {
        $data = $request->validate([
            'name'            => 'required|string|max:255',
            'description'     => 'nullable|string',
            'main_image'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'gallery.*'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'price'           => 'nullable|numeric',
            'duration'        => 'nullable|integer',
            'travel_time'     => 'nullable|integer',
            'google_place_id' => 'nullable|string|max:255',
        ]);

        if ($request->hasFile('main_image')) {
            $data['main_image'] = $request->file('main_image')->store('landmarks', 'public');
        }

        if ($request->hasFile('gallery')) {
            $galleryPaths = [];
            foreach ($request->file('gallery') as $file) {
                $galleryPaths[] = $file->store('landmarks/gallery', 'public');
            }
            $data['gallery'] = $galleryPaths;
        }

        $landmark->update($data);

        return redirect()->route('landmarks.index')->with('success', 'ღირსშესანიშნაობა განახლდა წარმატებით');
    }

    public function destroy(Landmark $landmark)
    {
        $landmark->delete();
        return redirect()->route('landmarks.index')->with('success', 'ღირსშესანიშნაობა წაიშალა');
    }
}
