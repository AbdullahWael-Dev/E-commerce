<?php

namespace App\Http\Livewire;

use App\Models\Contact;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class ContactComponent extends Component
{
    public $f_name;
    public $l_name;
    public $country;
    public $text;
    public function addContact(){
        $contact = new Contact();
        $contact->f_name = $this->f_name;
        $contact->l_name = $this->l_name;
        $contact->country = $this->country;
        $contact->text = $this->text;
        $contact->user_id = Auth::user()->id;
        $contact->save();
        return redirect()->route('home')->with('message','Your Message has Sent Successfully!!');    }
    public function render()
    {
        return view('livewire.contact-component')->layout('layouts.front');
    }
}
