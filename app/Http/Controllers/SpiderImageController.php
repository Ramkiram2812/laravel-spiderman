<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SpiderImage;

class SpiderImageController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $image = $request->file('image');

        $path = $image->store('spider-images', 'public');

        SpiderImage::create([
            'image_name' => $image->getClientOriginalName(),
            'image_path' => $path
        ]);

        return back()->with('success', 'Image uploaded successfully!');
    }

    public function index()
    {
        $images = SpiderImage::latest()->get();

        return view('spider', compact('images'));
    }
}