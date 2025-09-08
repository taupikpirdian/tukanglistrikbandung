<?php

namespace App\Http\Controllers;

use App\Models\AboutUs;
use App\Models\AboutUsImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AboutUsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $datas = AboutUs::all();
        return view('admin.about-us.index', compact('datas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $is_edit = false;
        $data = null;
        return view('admin.about-us.create', compact('is_edit', 'data'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $aboutUs = AboutUs::create([
            'name' => $request->name,
            'description' => $request->description,
        ]);


        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $imageName = time() . '_' . Str::random(10) . '.' . $image->getClientOriginalExtension();
                $path = $image->storeAs('about-us', $imageName, 'public');

                AboutUsImage::create([
                    'about_us_id' => $aboutUs->id,
                    'image' => $imageName,
                    'path' => Storage::url($path),
                ]);
            }
        }

        return redirect()->route('dashboard.about-us.index')->with('success', 'About Us created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $data = AboutUs::with('images')->findOrFail($id);
        return view('admin.about-us.show', compact('data'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $is_edit = true;
        $data = AboutUs::with('images')->findOrFail($id);
        return view('admin.about-us.create', compact('is_edit', 'data'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $aboutUs = AboutUs::findOrFail($id);
        $aboutUs->update([
            'name' => $request->name,
            'description' => $request->description,
        ]);

        if ($request->hasFile('images')) {
            // Delete old images
            foreach ($aboutUs->images as $image) {
                // Remove file from storage
                if ($image->path) {
                    $filePath = str_replace('/storage/', 'public/', $image->path);
                    Storage::delete($filePath);
                }
                $image->delete();
            }

            foreach ($request->file('images') as $image) {
                $imageName = time() . '_' . Str::random(10) . '.' . $image->getClientOriginalExtension();
                $path = $image->storeAs('about-us', $imageName, 'public');

                AboutUsImage::create([
                    'about_us_id' => $aboutUs->id,
                    'image' => $imageName,
                    'path' => Storage::url($path),
                ]);
            }
        }

        return redirect()->route('dashboard.about-us.index')->with('success', 'About Us updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $aboutUs = AboutUs::findOrFail($id);

        // Delete associated images
        foreach ($aboutUs->images as $image) {
            // Remove file from storage
            if ($image->path) {
                $filePath = str_replace('/storage/', 'public/', $image->path);
                Storage::delete($filePath);
            }
            $image->delete();
        }

        $aboutUs->delete();

        return redirect()->route('dashboard.about-us.index')->with('success', 'About Us deleted successfully.');
    }

    /**
     * Remove the specified image from storage.
     */
    public function destroyImage(string $id)
    {
        $image = AboutUsImage::findOrFail($id);

        // Remove file from storage
        if ($image->path) {
            $filePath = str_replace('/storage/', 'public/', $image->path);
            Storage::delete($filePath);
        }

        $image->delete();

        return response()->json(['success' => true]);
    }
}
