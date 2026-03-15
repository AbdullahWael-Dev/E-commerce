<?php

namespace App\Http\Controllers\Admin;

use App\Models\Category;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Storage;
use RealRashid\SweetAlert\Facades\Alert;

class CategoryController extends Controller
{

    public function index()
    {
        $categories = Category::all();
        return view('dashboard.category.index', compact('categories'));
    }


    public function create()
    {
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|unique:categories|max:255',
            'description' => 'required',

        ]);
        $input = $request->all();
        $b_exists = Category::where('name', $input['name'])->exists();
        if ($b_exists) {
            session()->flash('Error', 'the name is exist');
            return redirect()->route('dashboard.category.index');
        } else {

            Category::create([
                'name' => $request->name,
                'slug' => Str::slug($request->name),
                'description' => $request->description,
                'user_id' => Auth::id(),
            ]);
            Alert::success('Added Successfully');
            return redirect()->route('dashboard.category.index');
        }
    }


    public function show($id)
    {
        //
    }

    public function edit($id)
    {

    }


    public function update(Request $request)
    {
        $id = $request->id;
        $category = Category::findorfail($id);
        $validatedData = $request->validate([
            'name' => 'required|unique:categories,name,'.$id,
            'description' => 'required',
        ]);
        $input = $request->all();

            $category->update([
                'name' => $request->name,
                'slug' => Str::slug($request->name),
                'description' => $request->description,
                'user_id' => Auth::id(),
            ]);
            Alert::success('Updated Successfully');
            return redirect()->route('dashboard.category.index');

    }

    public function destroy(Request $request)
    {
        $category = Category::findorfail($request->id);
        $category->delete();
        Storage::disk('public_uploads')->delete('/category_images/' . $category->image);
        Alert::success('Deleted Successfully');
        return redirect()->route('dashboard.category.index');
    }
}
