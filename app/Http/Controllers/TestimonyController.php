<?php

namespace App\Http\Controllers;

use App\Models\Testimony;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TestimonyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $datas = Testimony::all();
        return view('admin.testimony.index', compact('datas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $is_edit = false;
        $data = null;
        return view('admin.testimony.create', compact('is_edit', 'data'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'location' => 'nullable|string|max:255',
            'image' => 'required',
        ]);

        $file = $request->file('image');
        $filename = Str::uuid()->toString() . '.' . $file->getClientOriginalExtension();
        $path = $file->storeAs('testimonies', $filename, 'public');

        Testimony::create([
            'name' => $request->name,
            'description' => $request->description,
            'location' => $request->location,
            'image' => $filename,
            'link' => $path,
        ]);

        return redirect()->route('dashboard.testimony.index')->with('success', 'Testimony created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $data = Testimony::findOrFail($id);
        return view('admin.testimony.show', compact('data'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $is_edit = true;
        $data = Testimony::findOrFail($id);
        return view('admin.testimony.create', compact('is_edit', 'data'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'location' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $testimony = Testimony::findOrFail($id);

        // Default data yang diupdate
        $data = [
            'name' => $request->name,
            'description' => $request->description,
            'location' => $request->location,
        ];

        // Kalau ada file baru
        if ($request->hasFile('image')) {
            // Hapus gambar lama
            if ($testimony->link && Storage::disk('public')->exists($testimony->link)) {
                Storage::disk('public')->delete($testimony->link);
            }

            // Upload gambar baru
            $file = $request->file('image');
            $filename = Str::uuid()->toString() . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('testimonies', $filename, 'public');

            // Simpan nama file dan path baru
            $data['image'] = $filename;
            $data['link'] = $path;
        }

        $testimony->update($data);

        return redirect()->route('dashboard.testimony.index')->with('success', 'Testimony updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $testimony = Testimony::findOrFail($id);

        // Hapus gambar dari storage
        if ($testimony->link && Storage::disk('public')->exists($testimony->link)) {
            Storage::disk('public')->delete($testimony->link);
        }

        $testimony->delete();

        return redirect()->route('dashboard.testimony.index')->with('success', 'Testimony deleted successfully');
    }
}
