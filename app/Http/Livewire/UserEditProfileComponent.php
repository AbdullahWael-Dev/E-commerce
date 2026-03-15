<?php

namespace App\Http\Livewire;

use App\Models\User;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserEditProfileComponent extends Component
{
    public $name;
    public $lname;
    public $email;
    public $password;
    public $password_confirmation;

    public function updated($fields)
    {
        $this->validateOnly($fields, [
            'password' => 'required|min:8|confirmed'
        ]);
    }

    public function mount(){
        $user = User::find(Auth::user()->id);
        $this->name = $user->name;
        $this->lname = $user->profile->lastname;
        $this->email = $user->email;
        // $this->mobile = $user->profile->mobile;
        // $this->address = $user->profile->address;
        // // $this->city = $user->profile->city;
        // $this->governorate = $user->profile->governorate;
        // $this->country = $user->profile->city;
    }
    public function updateprofile(){
        $this->validate([
            'password' => 'min:8|confirmed'
        ]);

        $user = User::find(Auth::user()->id);
        $user->name = $this->name;
        $user->password = Hash::make($this->password);
        $user->save();
        // $user->profile->mobile = $this->mobile;
        // $user->profile->address = $this->address;
        // $user->profile->city = $this->country;
        // $user->profile->governorate = $this->governorate;
        // $user->profile->country = $this->country;
        $user->profile->save();
        return redirect()->route('user.profile')->with('message','Profile Has been updated Sucessfully');
    }
    public function render()
    {
        return view('livewire.user-edit-profile-component')->layout('layouts.front');
    }
}
