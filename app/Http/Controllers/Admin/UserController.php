<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Storage;
use RealRashid\SweetAlert\Facades\Alert;

class UserController extends Controller
{

    public function index()
    {
        $users = User::all();
        return view('Dashboard.user.index', compact('users'));
    }


    public function create()
    {
        return view('Dashboard.user.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:255|unique:users,name',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|confirmed',
            'phone' => 'nullable',
            'address' => 'nullable',
            'image' => 'image',
        ]);


        if ($request->image) {
            Image::make($request->image)
                ->resize(300, null, function ($constraint) {
                    $constraint->aspectRatio();
                })
                ->save(public_path('uploads/user_images/' . $request->image->hashName()));

            $request_data['image'] = $request->image->hashName();
        } //end of if

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'phone' =>  $request->phone ?? Null,
            'address' =>  $request->address ?? Null,
            'image' => $request_data['image'] ?? Null,
        ]);
        Alert::success('Added Successfully');
        return redirect()->route('dashboard.user.index');
    }


    public function show($id)
    {
        //
    }


    public function edit($id)
    {
        $user = User::findorfail($id);
        return view('dashboard.user.edit', compact('user'));
    }


    public function update(Request $request, $id)
    {
        $user = User::findorfail($id);

        $request->validate([
            'name' => 'required|max:255|unique:users,name,' . $id,
            'email' => 'required|email|unique:users,email,' . $id,
            'password' => 'confirmed',
            'phone' => 'nullable',
            'address' => 'nullable',
            'image' => 'image',
        ]);

        if ($request->image) {
            Storage::disk('public_uploads')->delete('/user_images/' . $user->image);

            Image::make($request->image)
                ->resize(300, null, function ($constraint) {
                    $constraint->aspectRatio();
                })
                ->save(public_path('uploads/user_images/' . $request->image->hashName()));

            $request_data['image'] = $request->image->hashName();
        } //end of if
        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password == Null ? $user->password : bcrypt($request->password),
            'image' => $request->image == Null ? $user->image : $request_data['image'],
            'phone' =>  $request->phone ?? $user->phone,
            'address' =>  $request->address ?? $user->address,
        ]);

        Alert::success('Updated Successfully');
        return redirect()->route('dashboard.user.index');
    }


    public function destroy(Request $request)
    {
        $user = User::findorfail($request->id);
        Storage::disk('public_uploads')->delete('/user_images/' . $user->image);
        $user->delete();

        Alert::success('Deleted Successfully');
        return redirect()->route('dashboard.user.index');
    }
}
