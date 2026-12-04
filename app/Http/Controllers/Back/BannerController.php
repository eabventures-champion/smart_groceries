<?php

namespace App\Http\Controllers\Back;

use App\Models\Banner;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Http\Controllers\Controller;
use Image;

class BannerController extends Controller
{
    public function all_banner(){
        $banner = Banner::latest()->get();
        return view('back.admin.banner.all_banner', compact('banner'));
    }

    public function add_banner(){
        return view('back.admin.banner.add_banner');
    }

    public function store_banner(Request $request){
        $request->validate([
            'banner_title' => ['nullable', 'string', 'max:255'],
            'banner_url' => ['nullable', 'string', 'max:500'],
            'banner_image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $image = $request->file('banner_image');
        $name_gen = Str::uuid() . '.' . $image->extension();
        Image::make($image)->resize(768,450)->save(public_path('back/assets/images/products/banners/' . $name_gen));
        $save_url = 'back/assets/images/products/banners/' . $name_gen;

        Banner::insert([
            'banner_title' => $request->banner_title,
            'banner_url' => $request->banner_url,
            'banner_image' => $save_url, 
        ]);

       $notification = array(
            'message' => 'Banner Inserted Successfully',
            'alert-type' => 'success'
        );

        return redirect()->route('all.banner')->with($notification); 
    }

    public function edit_banner($id){
        $banner = Banner::findOrFail($id);
        return view('back.admin.banner.edit_banner', compact('banner'));
    }// End Method 

    public function update_banner(Request $request){
        $request->validate([
            'id' => ['required', 'integer', 'exists:banners,id'],
            'banner_title' => ['nullable', 'string', 'max:255'],
            'banner_url' => ['nullable', 'string', 'max:500'],
            'banner_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $banner = Banner::findOrFail($request->id);

        if ($request->hasFile('banner_image')) {
            $image = $request->file('banner_image');
            $name_gen = Str::uuid() . '.' . $image->extension();
            Image::make($image)->resize(768,450)->save(public_path('back/assets/images/products/banners/' . $name_gen));
            $save_url = 'back/assets/images/products/banners/' . $name_gen;

            if (!empty($banner->banner_image)) {
                $oldPath = public_path('back/assets/images/products/banners/' . basename($banner->banner_image));
                if (is_file($oldPath)) {
                    @unlink($oldPath);
                }
            }

            $banner->update([
                'banner_title' => $request->banner_title,
                'banner_url' => $request->banner_url,
                'banner_image' => $save_url, 
            ]);

           $notification = array(
                'message' => 'Banner Updated with image Successfully',
                'alert-type' => 'success'
            );

            return redirect()->route('all.banner')->with($notification); 
        } else {
            $banner->update([
                'banner_title' => $request->banner_title,
                'banner_url' => $request->banner_url, 
            ]);

           $notification = array(
                'message' => 'Banner Updated without image Successfully',
                'alert-type' => 'success'
            );

            return redirect()->route('all.banner')->with($notification); 
        } // end else
    }// End Method 

    public function delete_banner($id){
        $banner = Banner::findOrFail($id);
        if (!empty($banner->banner_image)) {
            $oldPath = public_path('back/assets/images/products/banners/' . basename($banner->banner_image));
            if (is_file($oldPath)) {
                @unlink($oldPath);
            }
        }

        $banner->delete();

        $notification = array(
            'message' => 'Banner Deleted Successfully',
            'alert-type' => 'success'
        );

        return redirect()->back()->with($notification); 
    }  
}
