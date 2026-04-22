<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{

    public function index()
    {
        $contacts = Contact::latest()->get();
        return view('contact.index', compact('contacts'));
    }

    public function create()
    {
        return view('contact.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'message' => 'required|string',
        ]);

        Contact::create($validated);

        return redirect()->back()->with('success', 'Paldies! Jūsu ziņa ir saņemta.');
    }

    public function updateStatus(Request $request, $id)
   {
    $request->validate([
        'status' => 'required|string|max:255',
    ]);

    $contact = Contact::findOrFail($id);

    $contact->status = $request->status;
    $contact->save();

    return redirect()->route('contacts.show', $id);
   }

    public function show(Contact $contact)
   {
    return view('contact.show', compact('contact'));
   }
}
