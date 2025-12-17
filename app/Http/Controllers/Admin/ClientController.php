<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function index(Request $request)
    {
        $query = Client::query();

        // Status filter
        if ($request->status !== null && $request->status !== '') {
            $query->where('status', $request->status);
        }

        // Search filter (name/email/phone)
        if ($request->search) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%')
                  ->orWhere('phone', 'like', '%' . $request->search . '%');
            });
        }

        // Date range filter (contract_date or created_at)
        if ($request->from) {
            $query->where(function($q) use ($request) {
                $q->whereDate('contract_date', '>=', $request->from)
                  ->orWhereDate('created_at', '>=', $request->from);
            });
        }

        if ($request->to) {
            $query->where(function($q) use ($request) {
                $q->whereDate('contract_date', '<=', $request->to)
                  ->orWhereDate('created_at', '<=', $request->to);
            });
        }

        $clients = $query->orderBy('id', 'DESC')->paginate(5)->withQueryString();
        return view('admin.clients.index', compact('clients'));
    }

    public function create()
    {
        return view('admin.clients.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'   => 'required',
            'email'  => 'required|email|unique:clients',
            'phone'  => 'nullable',
            'company' => 'nullable',
            'address' => 'nullable',
        ]);

        Client::create($request->all());

        return redirect()->route('admin.clients.index')
                         ->with('success', 'Client created successfully!');
    }

    public function edit($id)
    {
        $client = Client::findOrFail($id);
        return view('admin.clients.edit', compact('client'));
    }

    public function update(Request $request, $id)
    {
        $client = Client::findOrFail($id);

        $request->validate([
            'name'   => 'required',
            'email'  => 'required|email|unique:clients,email,' . $client->id,
        ]);

        $client->update($request->all());

        return redirect()->route('admin.clients.index')
                         ->with('success', 'Client updated successfully!');
    }

    public function destroy($id)
    {
        Client::findOrFail($id)->delete();

        return redirect()->route('admin.clients.index')
                         ->with('success', 'Client deleted successfully!');
    }
}
