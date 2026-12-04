<?php

namespace App\Http\Controllers\Back;

use App\Models\Slider;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Http\Controllers\Controller;
use Image;

class SliderController extends Controller
{
    public function all_slider(){
        $sliders = Slider::latest()->get();
        return view('back.admin.slider.all_slider', compact('sliders'));
    }

    public function add_slider(){
        return view('back.admin.slider.add_slider');
    }

    public function store_slider(Request $request){
        $request->validate([
            'slider_title' => ['nullable', 'string', 'max:255'],
            'short_title' => ['nullable', 'string', 'max:255'],
            'slider_image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $image = $request->file('slider_image');
        $name_gen = Str::uuid() . '.' . $image->extension();
        Image::make($image)->resize(2376,807)->save(public_path('back/assets/images/products/sliders/' . $name_gen));
        $save_url = 'back/assets/images/products/sliders/' . $name_gen;

        Slider::insert([
            'slider_title' => $request->slider_title,
            'short_title' => $request->short_title,
            'slider_image' => $save_url, 
        ]);

       $notification = array(
            'message' => 'Slider Inserted Successfully',
            'alert-type' => 'success'
        );

        return redirect()->route('all.slider')->with($notification); 
    }

    public function edit_slider($id){
        $sliders = Slider::findOrFail($id);
        return view('back.admin.slider.edit_slider', compact('sliders'));
    }// End Method 


    public function update_slider(Request $request){
        $request->validate([
            'id' => ['required', 'integer', 'exists:sliders,id'],
            'slider_title' => ['nullable', 'string', 'max:255'],
            'short_title' => ['nullable', 'string', 'max:255'],
            'slider_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $slider = Slider::findOrFail($request->id);

        if ($request->hasFile('slider_image')) {
            $image = $request->file('slider_image');
            $name_gen = Str::uuid() . '.' . $image->extension();
            Image::make($image)->resize(2376,807)->save(public_path('back/assets/images/products/sliders/' . $name_gen));
            $save_url = 'back/assets/images/products/sliders/' . $name_gen;

            if (!empty($slider->slider_image)) {
                $oldPath = public_path('back/assets/images/products/sliders/' . basename($slider->slider_image));
                if (is_file($oldPath)) {
                    @unlink($oldPath);
                }
            }

            $slider->update([
                'slider_title' => $request->slider_title,
                'short_title' => $request->short_title,
                'slider_image' => $save_url, 
            ]);

           $notification = array(
                'message' => 'Slider Updated with image Successfully',
                'alert-type' => 'success'
            );

            return redirect()->route('all.slider')->with($notification); 
        } else {
            $slider->update([
                'slider_title' => $request->slider_title,
                'short_title' => $request->short_title, 
            ]);

           $notification = array(
                'message' => 'Slider Updated without image Successfully',
                'alert-type' => 'success'
            );

            return redirect()->route('all.slider')->with($notification); 
        } // end else
    }// End Method 

    public function delete_slider($id){
        $slider = Slider::findOrFail($id);
        if (!empty($slider->slider_image)) {
            $oldPath = public_path('back/assets/images/products/sliders/' . basename($slider->slider_image));
            if (is_file($oldPath)) {
                @unlink($oldPath);
            }
        }

        $slider->delete();

        $notification = array(
            'message' => 'Slider Deleted Successfully',
            'alert-type' => 'success'
        );

        return redirect()->back()->with($notification); 
    }
}
