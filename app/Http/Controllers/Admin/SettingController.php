<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\ImageHelper;
use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:view setting')->only('index');
        $this->middleware('permission:edit setting')->only(['edit', 'update']);
    }

    /**
     * Display the settings form.
     * Auto-creates an empty row the very first time, so the form never
     * breaks on a fresh install with no settings row yet.
     */
    public function index()
    {
        $data = Setting::first() ?? Setting::create([]);

        return view('admin.settings.index', compact('data'));
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        //
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        //
    }

    /**
     * Update the company profile / branding settings.
     */
    public function update(Request $request, string $id)
    {
        $data = Setting::findOrFail($id);

        $validated = $request->validate([
            'company_name' => 'required|string|max:255',
            'company_tagline' => 'nullable|string|max:255',
            'company_address' => 'nullable|string',
            'company_phone' => 'nullable|string|max:50',
            'company_email' => 'nullable|string|max:255',
            'company_website' => 'nullable|string|max:255',
            'logo' => 'nullable|image|max:2048',
            'favicon' => 'nullable|image|max:1024',
        ]);

        // Handle logo upload
        if ($request->hasFile('logo')) {
            if ($data->logo) {
                Storage::disk('public')->delete($data->logo);
            }
            $validated['logo'] = ImageHelper::uploadImage($request->file('logo'));
        } else {
            unset($validated['logo']);
        }

        // Handle favicon upload
        if ($request->hasFile('favicon')) {
            if ($data->favicon) {
                Storage::disk('public')->delete($data->favicon);
            }
            $validated['favicon'] = ImageHelper::uploadImage($request->file('favicon'));
        } else {
            unset($validated['favicon']);
        }

        $data->update($validated);

        return redirect()->back()->with('success', 'Information updated successfully.');
    }

    public function destroy(string $id)
    {
        //
    }
}