<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller {
    public function index(Request $request) {
        $contacts = Contact::query()
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->when($request->search, fn($q) => $q->where('name','like','%'.$request->search.'%')
                ->orWhere('email','like','%'.$request->search.'%'))
            ->latest()->paginate(20)->withQueryString();
        return view('admin.contacts.index', compact('contacts'));
    }
    public function show(Contact $contact) {
        if ($contact->status === 'unread') $contact->markAsRead();
        return view('admin.contacts.show', compact('contact'));
    }
    public function update(Request $request, Contact $contact) {
        $contact->update($request->validate([
            'status'     => 'required|in:unread,read,replied',
            'admin_note' => 'nullable|string|max:1000',
        ]));
        return back()->with('success','Contact updated.');
    }
    public function destroy(Contact $contact) {
        $contact->delete();
        return redirect()->route('admin.contacts.index')->with('success','Message deleted.');
    }
}