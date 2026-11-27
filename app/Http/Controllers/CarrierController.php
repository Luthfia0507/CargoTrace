<?php

namespace App\Http\Controllers;

use App\Models\Carrier;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CarrierController extends Controller
{
    public function index()
    {
        $carriers = Carrier::latest()->paginate(10);

        return view('carriers.index', compact('carriers'));
    }

    public function create()
    {
        return view('carriers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:255|unique:carriers,code',
            'contact_email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:255',
            'website' => 'nullable|url|max:255',
            'is_active' => 'required|boolean',
        ]);

        Carrier::create($validated);

        return redirect()->route('carriers.index')
            ->with('success', 'Carrier berhasil ditambahkan.');
    }

    public function show(Carrier $carrier)
    {
        return view('carriers.show', compact('carrier'));
    }

    public function edit(Carrier $carrier)
    {
        return view('carriers.edit', compact('carrier'));
    }

    public function update(Request $request, Carrier $carrier)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => [
                'required',
                'string',
                'max:255',
                Rule::unique('carriers', 'code')->ignore($carrier->id),
            ],
            'contact_email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:255',
            'website' => 'nullable|url|max:255',
            'is_active' => 'required|boolean',
        ]);

        $carrier->update($validated);

        return redirect()->route('carriers.index')
            ->with('success', 'Data carrier berhasil diperbarui.');
    }

    public function destroy(Carrier $carrier)
    {
        $carrier->delete();

        return redirect()->route('carriers.index')
            ->with('success', 'Carrier berhasil dihapus.');
    }
}
