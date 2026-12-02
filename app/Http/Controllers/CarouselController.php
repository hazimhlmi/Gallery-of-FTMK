<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CarouselSlide;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class CarouselController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:5120',
        ]);

        if ($request->hasFile('image')) {
            $extension = $request->file('image')->getClientOriginalExtension();
            $filename = time() . '.' . $extension;
            $request->file('image')->move(public_path('images/carousel'), $filename);
            $validated['image'] = 'images/carousel/' . $filename;
        }

        // Assign staff_id if logged in as staff
        if (Auth::guard('staff')->check()) {
            $validated['staff_id'] = Auth::guard('staff')->id();
        }

        CarouselSlide::create($validated);

        return redirect()->back()->with('success', 'Slide added successfully!');
    }

    public function update(Request $request, $id)
    {
        $slide = CarouselSlide::findOrFail($id);

        $validated = $request->validate([
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:5120',
        ]);

        if ($request->hasFile('image')) {
            // Delete old image if it exists and is not a default asset
            if ($slide->image && !str_contains($slide->image, 'carousel-')) {
                $oldPath = public_path($slide->image);
                if (file_exists($oldPath)) {
                    unlink($oldPath);
                }
            }

            $extension = $request->file('image')->getClientOriginalExtension();
            $filename = time() . '.' . $extension;
            $request->file('image')->move(public_path('images/carousel'), $filename);
            $validated['image'] = 'images/carousel/' . $filename;
        }

        $slide->update($validated);

        return redirect()->back()->with('success', 'Slide updated successfully!');
    }

    public function archive($id)
    {
        $slide = CarouselSlide::findOrFail($id);
        $slide->delete();
        return redirect()->back()->with('success', 'Slide archived successfully!');
    }

    public function destroy($id)
    {
        $slide = CarouselSlide::withTrashed()->findOrFail($id);

        // Delete image file if it exists
        if ($slide->image && !str_contains($slide->image, 'carousel-')) {
            $filePath = public_path($slide->image);
            if (file_exists($filePath)) {
                unlink($filePath);
            }
        }

        $slide->forceDelete();
        return redirect()->back()->with('success', 'Slide permanently deleted!');
    }

    public function restore($id)
    {
        $slide = CarouselSlide::withTrashed()->findOrFail($id);
        $slide->restore();
        return back()->with('success', 'Slide restored.');
    }
}
