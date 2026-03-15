<?php

namespace App\Http\Controllers\Admin;

use App\Models\Photo;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Str;
use App\Models\Sub_Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\Size;
use Illuminate\Support\Facades\File;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Storage;
use RealRashid\SweetAlert\Facades\Alert;

class ProductController extends Controller
{

    public function index()
    {
        $products = Product::with(['category', 'sub_category'])->orderByDesc('id')->paginate(100);
        return view('dashboard.product.index', compact('products'));
    }


    public function create()
    {
        $categories = Category::all();
        $sub_categories = Sub_Category::all();
        return view('Dashboard.product.create', compact('sub_categories', 'categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'mainTitle' => 'required|max:250',
            'subTitle' => 'required|max:250',
            'description' => 'required',
            'price' => 'required|numeric',
            'qty' => 'required|numeric',
            'category' => 'required',
            'sub_category' => 'required',
            'image' => 'image|required',
            'sub_images' => 'max:4',
            'color' => 'required',
            'size' => 'nullable'
        ]);
        $request_data = $request->all();

        if ($request->image) {
            Image::make($request->image)
                ->resize(300, null, function ($constraint) {
                    $constraint->aspectRatio();
                })
                ->save(public_path('uploads/product_images/' . $request->image->hashName()));

            $request_data['image'] = $request->image->hashName();
        } //end of if


        Product::create([
            'mainTitle' => $request->mainTitle,
            'subTitle' => $request->subTitle,
            'slug'   => Str::slug($request->mainTitle),
            'description' => $request->description,
            'price' => $request->price,
            'sale_price' => $request->sale_price,
            'qty' => $request->qty,
            'color' => $request->color,
            'category_id' => $request->category,
            'sub__category_id' => $request->sub_category,
            'image' => $request_data['image'],
            'size' => $request->size ?? null
        ]);
        $product_id = Product::latest()->first()->id;



        if ($request->hasFile("sub_images")) {
            $files = $request->file("sub_images");
            foreach ($files as $file) {
                $imageName = time() . '_' . $file->getClientOriginalName();
                $file->move(\public_path("/uploads/product_images/sub_images"), $imageName);
                Photo::create([
                    'image' => $imageName,
                    'product_id' => $product_id,
                ]);
            }
        }

        Alert::success('Added Successfully');
        return redirect()->route('dashboard.product.index');
    }


    public function show($id)
    {
        $product = Product::with(['category', 'sub_category', 'images'])->findorfail($id);
        return view('Dashboard.product.show', compact('product'));
    }

    public function edit($id)
    {
        $product = Product::findorfail($id);
        $categories = Category::all();
        $sub_categories = Sub_Category::all();

        return view('Dashboard.product.edit', compact('sub_categories', 'categories', 'product'));
    }

    public function update(Request $request, $id)
    {
        $product = Product::findorfail($id);
        // $sizes = Size::where('product_id',$id);
        $request->validate([
            'mainTitle' => 'required|max:250',
            'subTitle' => 'required|max:250',
            'description' => 'required',
            'price' => 'required|numeric',
            'qty' => 'required|numeric',
            'color' => 'required',
            'category' => 'required',
            'image' => 'image',
            'sub_images' => 'max:4',
        ]);

        $request_data = $request->all();

        if ($request->image) {
            Storage::disk('public_uploads')->delete('/product_images/' . $product->image);

            Image::make($request->image)
                ->resize(300, null, function ($constraint) {
                    $constraint->aspectRatio();
                })
                ->save(public_path('uploads/product_images/' . $request->image->hashName()));

            $request_data['image'] = $request->image->hashName();
        } //end of if
        $product->update([
            'mainTitle' => $request->mainTitle,
            'subTitle' => $request->subTitle,
            'slug'   => Str::slug($request->mainTitle),
            'description' => $request->description,
            'price' => $request->price,
            'sale_price' =>  $request->sale_price == Null ? $product->sale_price : $request->sale_price,
            'qty' => $request->qty,
            'color' => $request->color,
            'category_id' => $request->category,
            'sub__category_id' => $request->sub_category == Null ? $product->sub__category_id : $request->sub_category,
            'image' => $request->image == Null ? $product->image : $request_data['image'],
            'size' => $request->size == Null ? $product->size : $request->size,
        ]);

        if ($request->hasFile("sub_images")) {
            $images = Photo::where("product_id", $product->id)->get();
            foreach ($images as $image) {
                if (File::exists("uploads/product_images/sub_images/" . $image->image)) {
                    File::delete("uploads/product_images/sub_images/" . $image->image);
                }
                $image->delete();
            }
            $files = $request->file("sub_images");
            foreach ($files as $file) {
                $imageName = time() . '_' . $file->getClientOriginalName();
                $file->move(\public_path("/uploads/product_images/sub_images"), $imageName);
                Photo::create([
                    'image' => $imageName,
                    'product_id' => $product->id,
                ]);
            }
        }

        Alert::success('Updated Successfully');
        return redirect()->route('dashboard.product.index');
    }

    public function destroy(Request $request)
    {
        $product = Product::findorfail($request->id);
        $images = Photo::where("product_id", $product->id)->get();
        foreach ($images as $image) {
            if (File::exists("uploads/product_images/sub_images/" . $image->image)) {
                File::delete("uploads/product_images/sub_images/" . $image->image);
            }
            $image->delete();
        }
        Storage::disk('public_uploads')->delete('/product_images/' . $product->image);
        Product::destroy($request->id);
        $product->delete();
        Alert::success('Deleted Successfully');
        return redirect()->route('dashboard.product.index');
    }
    public function getsub_categories($id)
    {
        $sub_categories = DB::table("sub__categories")->where("category_id", $id)->pluck("name", "id");
        return json_encode($sub_categories);
    }
    public function getsize($id)
    {
        $sub_categories = DB::table("size_sub_categories")->where("sub__category_id", $id)->pluck("size", "id");
        return json_encode($sub_categories);
    }
}
