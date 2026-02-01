<?php

namespace App\Http\Controllers\Admin\Website;

use App\Http\Controllers\Controller;
use App\Models\Website\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index() {
        $contacts = Contact::all();
        return view('admin.website.contact.index',[
            'contacts' => $contacts,
        ]);
    }

    public function store(Request $request) {

        $request->validate([
            'branch' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:255',
            'whatsapp' => 'nullable|string|max:255',
            'email' => 'nullable|string|max:255',
            'map' => 'nullable|string',
        ]);

        $contact = new Contact();
        $contact->branch = $request->branch;
        $contact->address = $request->address;
        $contact->phone = $request->phone;
        $contact->whatsapp = $request->whatsapp;
        $contact->email = $request->email;
        $contact->map = $request->map;
        $contact->save();
        return redirect()->route('contact')->with('success', 'Contact created successfully.');
    }

    public function toggleStatus($id)
    {
        $contact = Contact::findOrFail($id);
        $contact->status = !$contact->status;
        $contact->save();
        return redirect()->route('contact')->with('success', 'Contact status updated successfully.');
    }

    public function update(Request $request, $id)
    {

        $request->validate([
            'address' => 'nullable|string|max:255',
            'branch' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:255',
            'whatsapp' => 'nullable|string|max:255',
            'email' => 'nullable|string|max:255',
            'map' => 'nullable|string',
        ]);
        $contact = Contact::findOrFail($id);
        $contact->branch = $request->branch;
        $contact->address = $request->address;
        $contact->phone = $request->phone;
        $contact->whatsapp = $request->whatsapp;
        $contact->email = $request->email;
        $contact->map = $request->map;

        $contact->save();
        return redirect()->route('contact')->with('success', 'Contact updated successfully.');
    }

    public function destroy($id)
    {
        $contact = Contact::findOrFail($id);
        $contact->delete();
        return redirect()->route('contact')->with('success', 'Contact deleted successfully.');
    }
}
