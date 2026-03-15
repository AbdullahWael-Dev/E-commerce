<?php

namespace App\Http\Controllers\Admin;

use App\Models\Category;
use Illuminate\Support\Str;
use App\Models\Sub_Category;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use RealRashid\SweetAlert\Facades\Alert;

class Sub_CategoryController extends Controller
{

    public function index()
    {
        $sub_categories = Sub_Category::all();
        $categories = Category::all();
        return view('dashboard.sub_category.index',compact('sub_categories','categories'));
    }


    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:255',
            'category_id' => 'required',
        ]);
        Sub_Category::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'category_id' => $request->category_id,
        ]);
        Alert::success('Added Successfully');
        return redirect()->route('dashboard.sub_category.index');
    }


    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request)
    {
        $sub_category = Sub_Category::findorfail($request->sub_category_id);
        $id = $request->sub_category_id;
        $request->validate([
            'name' => 'required|max:255',
        ]);

        $category_id = Category::where('name',$request->category_name)->first()->id;

            $sub_category->update([
                'name' => $request->name,
                'slug' => Str::slug($request->name),
                'category_id' => $category_id,
            ]);
            Alert::success('Upadted Successfully');
            return redirect()->route('dashboard.sub_category.index');

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request)
    {
        Sub_Category::destroy($request->id);
        Alert::success('Deleted Successfully');
        return redirect()->route('dashboard.sub_category.index');
    }
}
