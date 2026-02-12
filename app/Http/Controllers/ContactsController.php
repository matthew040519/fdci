<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\contacts;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ContactsController extends Controller
{
    //'
    public function index()
    {
        $contacts = contacts::where('user_id', Auth::user()->id)->paginate(5);
        return view('contacts', compact('contacts'));
    }
    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255',
            'phone' => 'required|string|max:20',
            'company' => 'required|string|max:255',
        ]);

        try {
            contacts::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'company' => $validated['company'],
                'user_id' => Auth::user()->id,
            ]);
            return redirect()->route('users.contacts')->with('success', 'Contact added successfully.');
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to add contact', 'details' => $e->getMessage()], 500);
        }
    }

    public function search(Request $request)
    {
        $search = $request->input('search');

        $contacts = contacts::when($search, function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('company', 'like', "%{$search}%");
            })->where('user_id', Auth::user()->id)
            ->orderBy('name')
            ->paginate(5);

        if ($request->ajax()) {
            return view('partials.contacts', compact('contacts'))->render();
        }

        return view('contacts.index', compact('contacts'));
    }

    public function edit($id)
    {
        try {
            $contact = contacts::findOrFail($id);
            return view('edit-contacts', compact('contact'));
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to load contact for editing', 'details' => $e->getMessage()], 500);
        }
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255',
            'phone' => 'required|string|max:20',
            'company' => 'required|string|max:255',
        ]);

        try {
            $contact = contacts::findOrFail($id);
            $contact->update($validated);
            return redirect()->route('users.contacts')->with('success', 'Contact updated successfully.');
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to update contact', 'details' => $e->getMessage()], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $contact = contacts::findOrFail($id);
            $contact->delete();
            return redirect()->route('users.contacts')->with('success', 'Contact deleted successfully.');
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to delete contact', 'details' => $e->getMessage()], 500);
        }
    }
}
