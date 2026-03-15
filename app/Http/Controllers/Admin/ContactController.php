<?php

namespace App\Http\Controllers\Admin;

use App\Models\Contact;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use RealRashid\SweetAlert\Facades\Alert;

class ContactController extends Controller
{

    public function index()
    {
        $contacts = Contact::orderByDesc('id')->paginate(100);
        return view('Dashboard.contact.index',compact('contacts'));
    }


    public function destroy(Request $request)
    {
        $contact = Contact::findorfail($request->id);
        $contact->delete();
        Alert::success('Deleted Successfully');
        return redirect()->route('dashboard.contact.index');
    }
}
