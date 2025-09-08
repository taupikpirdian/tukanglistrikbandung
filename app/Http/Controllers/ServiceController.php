<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Support\Str;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $datas = Service::all();
        return view('admin.service.index', compact('datas'));
    }

    public function create()
    {
        $is_edit = false;
        $data = null;
        $icons = [
            'bi bi-lightning-charge-fill',
            'bi bi-tools',
            'bi bi-house-gear-fill',
            'bi bi-lightbulb-fill',
            'bi bi-hammer',
            'bi bi-lightning-charge'
        ];
        return view('admin.service.create', compact('is_edit', 'data', 'icons'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'nullable|string|max:255',
            'description' => 'required|string',
            'icon' => 'required',
        ]);

        Service::create([
            'name' => $request->name,
            'description' => $request->description,
            'icon' => $request->icon,
            'slug' => Str::slug($request->name),
        ]);

        return redirect()->route('dashboard.service.index')->with('success', 'Data created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $data = Service::findOrFail($id);
        return view('admin.service.show', compact('data'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $icons = [
            'bi bi-lightning-charge-fill',
            'bi bi-tools',
            'bi bi-house-gear-fill',
            'bi bi-lightbulb-fill',
            'bi bi-hammer',
            'bi bi-lightning-charge'
        ];
        $is_edit = true;
        $data = Service::findOrFail($id);
        return view('admin.service.create', compact('is_edit', 'data', 'icons'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'nullable|string|max:255',
            'description' => 'required|string',
            'icon' => 'required',
        ]);

        $service = Service::findOrFail($id);

        // Default data yang diupdate
        $data = [
            'name' => $request->name,
            'description' => $request->description,
            'icon' => $request->icon,
            'slug' => Str::slug($request->name),
        ];

        $service->update($data);

        return redirect()->route('dashboard.service.index')->with('success', 'Data updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $data = Service::findOrFail($id);
        $data->delete();

        return redirect()->route('dashboard.service.index')->with('success', 'Data deleted successfully');
    }
}
