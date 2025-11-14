<?php

namespace App\Http\Controllers;

use App\Models\Fruit; // <--- INI DIA YANG HILANG DARI KODE ANDA
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FruitController extends Controller
{
    public function index()
    {
        $fruits = Fruit::latest()->get();
        return view('fruits.index', compact('fruits'));
    }

    public function create()
    {
        return view('fruits.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_buah' => 'required|string|max:255',
            'harga' => 'required|numeric',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('fruit', 'public'); 
        }

        Fruit::create($validated);

        return redirect()->route('fruits.index')->with('success', 'Buah berhasil ditambahkan!');
    }

    public function edit(Fruit $fruit)
    {
        return view('fruits.edit', compact('fruit'));
    }

    public function update(Request $request, Fruit $fruit)
    {
        $validated = $request->validate([
            'nama_buah' => 'required|string|max:255',
            'harga' => 'required|numeric',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        if ($request->hasFile('foto')) {
            if ($fruit->foto && Storage::disk('public')->exists($fruit->foto)) {
                Storage::disk('public')->delete($fruit->foto);
            }
            $validated['foto'] = $request->file('foto')->store('fruit', 'public');
        }

        $fruit->update($validated);

        return redirect()->route('fruits.index')->with('success', 'Buah berhasil diperbarui!');
    }

    public function destroy(Fruit $fruit)
    {
        if ($fruit->foto && Storage::disk('public')->exists($fruit->foto)) {
            Storage::disk('public')->delete($fruit->foto);
        }

        $fruit->delete();

        return redirect()->route('fruits.index')->with('success', 'Buah berhasil dihapus!');
    }
}