<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class ContactController extends Controller
{
    // Store new contact enquiry (public)
    public function store(Request $request)
    {
        $request->validate([
            'name'    => 'required',
            'email'   => 'required|email',
            'phone'   => 'nullable',
            'message' => 'required|min:10',
        ]);

        Contact::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'message' => $request->message,
        ]);

        // Handle AJAX requests
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Your message has been sent successfully!'
            ]);
        }

        return back()->with('success', 'Your message has been sent successfully!');
    }

    // List all enquiries (admin)
    public function index(Request $request)
    {
        $query = Contact::query();

        // Status filter (only if column exists)
        if ($request->status && Schema::hasColumn('contacts', 'status')) {
            $query->where('status', $request->status);
        }

        // Search filter (name/email/phone/message)
        if ($request->search) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%')
                  ->orWhere('phone', 'like', '%' . $request->search . '%')
                  ->orWhere('message', 'like', '%' . $request->search . '%');
            });
        }

        // Date range filter (created_at)
        if ($request->from) {
            $query->whereDate('created_at', '>=', $request->from);
        }

        if ($request->to) {
            $query->whereDate('created_at', '<=', $request->to);
        }

        $contacts = $query->orderBy('id', 'DESC')->paginate(15)->withQueryString();
        $hasStatusColumn = Schema::hasColumn('contacts', 'status');
        return view('admin.contact_enquiries', compact('contacts', 'hasStatusColumn'));
    }

    // View single enquiry (admin)
    public function show($id)
    {
        $contact = Contact::findOrFail($id);
        $hasStatusColumn = Schema::hasColumn('contacts', 'status');
        return view('admin.contact_enquiries_show', compact('contact', 'hasStatusColumn'));
    }

    // Update status (admin)
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:new,responded,archived'
        ]);

        $contact = Contact::findOrFail($id);
        
        // Only update status if column exists
        if (Schema::hasColumn('contacts', 'status')) {
            $contact->update(['status' => $request->status]);
            
            $statusMessages = [
                'new' => 'Enquiry marked as new',
                'responded' => 'Enquiry marked as responded',
                'archived' => 'Enquiry archived'
            ];
            
            return redirect()->back()->with('success', $statusMessages[$request->status] . ' successfully!');
        } else {
            return redirect()->back()->with('error', 'Status feature is not available. Please run database migrations.');
        }
    }

    // Delete enquiry (admin)
    public function destroy($id)
    {
        Contact::findOrFail($id)->delete();
        return redirect()->route('admin.contact_enquiries')->with('success', 'Contact enquiry deleted successfully!');
    }
}

