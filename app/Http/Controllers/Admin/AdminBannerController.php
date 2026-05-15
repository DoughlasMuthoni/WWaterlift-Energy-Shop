<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\SiteSetting;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminBannerController extends Controller
{
    public function index()
    {
        $banners = SiteSetting::get('banner_images', []);
        return view('admin.banners.index', compact('banners'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'image' => ['required', 'image', 'max:4096', 'mimes:jpg,jpeg,png,webp'],
        ]);

        $path = $request->file('image')->store('banners', 'public');

        $banners = SiteSetting::get('banner_images', []);
        $banners[] = $path;
        SiteSetting::set(['banner_images' => array_values($banners)]);

        return back()->with('success', 'Banner uploaded successfully.');
    }

    public function destroy(int $index)
    {
        $banners = SiteSetting::get('banner_images', []);

        if (isset($banners[$index])) {
            Storage::disk('public')->delete($banners[$index]);
            array_splice($banners, $index, 1);
            SiteSetting::set(['banner_images' => array_values($banners)]);
        }

        return back()->with('success', 'Banner removed.');
    }
}
