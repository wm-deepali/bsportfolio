<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Service;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::latest()->get();

        return view('admin.services.index', compact('services'));
    }

    public function create()
    {
        return view('admin.services.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'             => 'required|string|max:255',
            'slug'              => 'nullable|string|max:255|unique:services,slug',
            'short_description' => 'nullable|string|max:1000',
            'content'           => 'required|string',
            'meta_title'        => 'nullable|string|max:255',
            'meta_description'  => 'nullable|string|max:500',
            'image'             => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'icon' => 'nullable|string|max:255',
        ]);

        $slug = $request->slug
            ? Str::slug($request->slug)
            : Str::slug($request->title);

        if (empty($slug)) {
            $slug = str_replace(' ', '-', $request->title);
        }

        $imageName = null;

        if ($request->hasFile('image')) {

            $file = $request->file('image');

            $filename = Str::slug($request->title)
                . '-' . time()
                . '.' . $file->extension();

            $imageName = $file->storeAs(
                'services',
                $filename,
                'public'
            );
        }

        Service::create([
            'title' => $request->title,

            'slug' => $slug,

            'meta_title' => $request->meta_title ?? $request->title,

            'meta_description' => $request->meta_description
                ?? Str::limit(strip_tags($request->content), 150),

            'image' => $imageName,

            'short_description' => $request->short_description,

            'content' => $request->content,

            'show_home' => $request->has('show_home') ? 1 : 0,

            'status' => $request->has('status') ? 1 : 0,

            'icon' => $request->icon,
        ]);

        return redirect()
            ->route('admin.services.index')
            ->with('success', 'Service Added Successfully');
    }

    public function edit($id)
    {
        $service = Service::findOrFail($id);

        return view('admin.services.edit', compact('service'));
    }

    public function update(Request $request, $id)
    {
        $service = Service::findOrFail($id);

        $request->validate([
            'title'             => 'required|string|max:255',
            'slug'              => 'nullable|string|max:255|unique:services,slug,' . $service->id,
            'short_description' => 'nullable|string|max:1000',
            'content'           => 'required|string',
            'meta_title'        => 'nullable|string|max:255',
            'meta_description'  => 'nullable|string|max:500',
            'image'             => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'icon' => 'nullable|string|max:255',
        ]);

        $slug = $request->slug
            ? Str::slug($request->slug)
            : Str::slug($request->title);

        if (empty($slug)) {
            $slug = str_replace(' ', '-', $request->title);
        }

        $imageName = $service->image;

        if ($request->hasFile('image')) {

            if (
                $service->image &&
                Storage::disk('public')->exists($service->image)
            ) {
                Storage::disk('public')->delete($service->image);
            }

            $file = $request->file('image');

            $filename = Str::slug($request->title)
                . '-' . time()
                . '.' . $file->extension();

            $imageName = $file->storeAs(
                'services',
                $filename,
                'public'
            );
        }

        $service->update([
            'title' => $request->title,

            'slug' => $slug,

            'meta_title' => $request->meta_title ?? $request->title,

            'meta_description' => $request->meta_description
                ?? Str::limit(strip_tags($request->content), 150),

            'image' => $imageName,

            'short_description' => $request->short_description,

            'content' => $request->content,

            'show_home' => $request->has('show_home') ? 1 : 0,

            'status' => $request->has('status') ? 1 : 0,

            'icon' => $request->icon,
        ]);

        return redirect()
            ->route('admin.services.index')
            ->with('success', 'Service Updated Successfully');
    }

    public function destroy($id)
    {
        $service = Service::findOrFail($id);

        if (
            $service->image &&
            Storage::disk('public')->exists($service->image)
        ) {
            Storage::disk('public')->delete($service->image);
        }

        $service->delete();

        return response()->json([
            'message' => 'Service Deleted Successfully'
        ]);
    }
}