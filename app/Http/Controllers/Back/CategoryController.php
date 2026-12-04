<?php

namespace App\Http\Controllers\Back;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Http\Controllers\Controller;
use Image;

class CategoryController extends Controller
{
    public function all_categories(){
        $categories = Category::latest()->get();
        return view('back.admin.category.all_categories', compact('categories'));
    }

    public function add_category(){
        return view('back.admin.category.add_category');
    }

    public function store_category(Request $request){
        $request->validate([
            'category_name' => ['required', 'string', 'max:255'],
            'category_photo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $image = $request->file('category_photo');
        $name_gen = Str::uuid() . '.' . $image->extension();
        Image::make($image)->resize(120, 120)->save(public_path('back/assets/images/category/' . $name_gen));
        $save_url = 'back/assets/images/category/' . $name_gen;

        Category::insert([
            'category_name' => $request->category_name,
            'category_slug' => Str::slug($request->category_name),
            'category_photo' => $save_url,
        ]);

        $notification = array(
            'message' => 'Category inserted successfully',
            'alert-type' => 'success'
        );
        
        return redirect()->route('all.categories')->with($notification);
    }

    public function edit_category($id){
        $category = Category::findOrFail($id);
        return view('back.admin.category.edit_category', compact('category'));
    }

    public function update_category(Request $request){
        $request->validate([
            'id' => ['required', 'integer', 'exists:categories,id'],
            'category_name' => ['required', 'string', 'max:255'],
            'category_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $category = Category::findOrFail($request->id);

        if($request->hasFile('category_photo')){
            $image = $request->file('category_photo');
            $name_gen = Str::uuid() . '.' . $image->extension();
            Image::make($image)->resize(120, 120)->save(public_path('back/assets/images/category/' . $name_gen));
            $save_url = 'back/assets/images/category/' . $name_gen;

            if (!empty($category->category_photo)) {
                $oldPath = public_path('back/assets/images/category/' . basename($category->category_photo));
                if (is_file($oldPath)) {
                    @unlink($oldPath);
                }
            }

            $category->update([
                'category_name' => $request->category_name,
                'category_slug' => Str::slug($request->category_name),
                'category_photo' => $save_url,
            ]);

            $notification = array(
                'message' => 'Category updated with image successfully',
                'alert-type' => 'success'
            );
            
            return redirect()->route('all.categories')->with($notification);

        }else{
            $category->update([
                'category_name' => $request->category_name,
                'category_slug' => Str::slug($request->category_name),
            ]);

            $notification = array(
                'message' => 'Category updated without image successfully',
                'alert-type' => 'success'
            );
            
            return redirect()->route('all.categories')->with($notification);
        }
    }

    public function delete_category($id){
        $category = Category::findOrFail($id);
        if (!empty($category->category_photo)) {
            $oldPath = public_path('back/assets/images/category/' . basename($category->category_photo));
            if (is_file($oldPath)) {
                @unlink($oldPath);
            }
        }

        $category->delete();

        $notification = array(
            'message' => 'Category Deleted Successfully',
            'alert-type' => 'success'
        );

        return redirect()->back()->with($notification);
    }
}

