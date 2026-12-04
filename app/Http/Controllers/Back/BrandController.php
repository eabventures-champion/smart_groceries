<?php

namespace App\Http\Controllers\Back;

use App\Models\Brand;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Http\Controllers\Controller;
use Image;

class BrandController extends Controller
{
    public function all_brands(){
        $brands = Brand::latest()->get();
        return view('back.admin.brand.all_brands', compact('brands'));
    }

    public function add_brand(){
        return view('back.admin.brand.add_brand');
    }

    public function store_brand(Request $request){
        $request->validate([
            'brand_name' => ['required', 'string', 'max:255'],
            'brand_image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $image = $request->file('brand_image');
        $name_gen = Str::uuid() . '.' . $image->extension();
        Image::make($image)->resize(300, 300)->save(public_path('back/assets/images/brand/' . $name_gen));
        $save_url = 'back/assets/images/brand/' . $name_gen;

        Brand::insert([
            'brand_name' => $request->brand_name,
            'brand_slug' => Str::slug($request->brand_name),
            'brand_image' => $save_url,
        ]);

        $notification = array(
            'message' => 'Brand inserted successfully',
            'alert-type' => 'success'
        );
        
        return redirect()->route('all.brands')->with($notification);
    }

    public function edit_brand($id){
        $brand = Brand::findOrFail($id);
        return view('back.admin.brand.brand_edit', compact('brand'));
    }

    public function update_brand(Request $request){
        $request->validate([
            'id' => ['required', 'integer', 'exists:brands,id'],
            'brand_name' => ['required', 'string', 'max:255'],
            'brand_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $brand = Brand::findOrFail($request->id);

        if($request->hasFile('brand_image')){
            $image = $request->file('brand_image');
            $name_gen = Str::uuid() . '.' . $image->extension();
            Image::make($image)->resize(300, 300)->save(public_path('back/assets/images/brand/' . $name_gen));
            $save_url = 'back/assets/images/brand/' . $name_gen;

            // Delete old image using DB value (never $request->old_image) to prevent path traversal.
            if (!empty($brand->brand_image)) {
                $oldPath = public_path('back/assets/images/brand/' . basename($brand->brand_image));
                if (is_file($oldPath)) {
                    @unlink($oldPath);
                }
            }

            $brand->update([
                'brand_name' => $request->brand_name,
                'brand_slug' => Str::slug($request->brand_name),
                'brand_image' => $save_url,
            ]);

            $notification = array(
                'message' => 'Brand updated with image successfully',
                'alert-type' => 'success'
            );
            
            return redirect()->route('all.brands')->with($notification);

        }else{
            $brand->update([
                'brand_name' => $request->brand_name,
                'brand_slug' => Str::slug($request->brand_name),
            ]);

            $notification = array(
                'message' => 'Brand updated without image successfully',
                'alert-type' => 'success'
            );
            
            return redirect()->route('all.brands')->with($notification);
        }
    }

    public function delete_brand($id){
        $brand = Brand::findOrFail($id);
        if (!empty($brand->brand_image)) {
            $oldPath = public_path('back/assets/images/brand/' . basename($brand->brand_image));
            if (is_file($oldPath)) {
                @unlink($oldPath);
            }
        }

        $brand->delete();

        $notification = array(
            'message' => 'Brand Deleted Successfully',
            'alert-type' => 'success'
        );

        return redirect()->back()->with($notification);
    }
}
