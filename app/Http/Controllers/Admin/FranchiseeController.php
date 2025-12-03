<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Franchisee;
use Illuminate\Http\Request;

class FranchiseeController extends Controller
{
    public function index() {
        $franchisees = Franchisee::all();
        return view('admin.franchisees.index', compact('franchisees'));
    }

    public function create() {
        return view('admin.franchisees.create');
    }

    public function store(Request $request) {
        $validated = $request->validate([
            'name' => 'required|max:255',
            'location' => 'required',
            'phone' => 'nullable|string',
        ]);

        Franchisee::create($validated);
        return redirect()->route('admin.franchisees.index')->with('success', 'Franchisee berhasil ditambahkan.');
    }

    public function edit(Franchisee $franchisee) {
        return view('admin.franchisees.edit', compact('franchisee'));
    }

    public function update(Request $request, Franchisee $franchisee) {
        $validated = $request->validate([
            'name' => 'required|max:255',
            'location' => 'required',
            'phone' => 'nullable|string',
        ]);

        $franchisee->update($validated);
        return redirect()->route('admin.franchisees.index')->with('success', 'Franchisee berhasil diperbarui.');
    }

    public function destroy(Franchisee $franchisee) {
        // Note: Pastikan User dan Inventory terkait dihandle (constrained on delete/set null)
        $franchisee->delete();
        return redirect()->route('admin.franchisees.index')->with('success', 'Franchisee berhasil dihapus.');
    }
}