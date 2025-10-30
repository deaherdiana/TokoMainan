<?php

namespace App\Http\Controllers;

use App\Models\Toy;
use App\Models\Category;
use App\Models\Supplier;
use Illuminate\Http\Request;

class ToyController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $toys = Toy::with(['category', 'supplier'])
            ->when($search, function($query, $search) {
                return $query->where('nama_mainan', 'like', "%{$search}%")
                             ->orWhere('deskripsi', 'like', "%{$search}%")
                             ->orWhereHas('category', function($q) use ($search) {
                                 $q->where('nama_kategori', 'like', "%{$search}%");
                             })
                             ->orWhereHas('supplier', function($q) use ($search) {
                                 $q->where('nama_supplier', 'like', "%{$search}%");
                             });
            })
            ->paginate(10);

        return view('toys.index', compact('toys', 'search'));
    }

    public function create()
    {
        $categories = Category::all();
        $suppliers = Supplier::all();
        return view('toys.create', compact('categories', 'suppliers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_mainan' => 'required|max:255',
            'category_id' => 'required|exists:categories,id',
            'supplier_id' => 'required|exists:suppliers,id',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'deskripsi' => 'nullable',
        ]);

        $data = $request->all();
        $data['foto'] = 'default.jpg'; // Simplified, bisa ditambah upload foto

        Toy::create($data);

        return redirect()->route('toys.index')->with('success', 'Mainan berhasil ditambahkan!');
    }

    public function show(Toy $toy)
    {
        $toy->load(['category', 'supplier']);
        return view('toys.show', compact('toy'));
    }

    public function edit(Toy $toy)
    {
        $categories = Category::all();
        $suppliers = Supplier::all();
        return view('toys.edit', compact('toy', 'categories', 'suppliers'));
    }

    public function update(Request $request, Toy $toy)
    {
        $request->validate([
            'nama_mainan' => 'required|max:255',
            'category_id' => 'required|exists:categories,id',
            'supplier_id' => 'required|exists:suppliers,id',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'deskripsi' => 'nullable',
        ]);

        $toy->update($request->all());

        return redirect()->route('toys.index')->with('success', 'Mainan berhasil diupdate!');
    }

    public function destroy(Toy $toy)
    {
        $toy->delete();
        return redirect()->route('toys.index')->with('success', 'Mainan berhasil dihapus!');
    }
}