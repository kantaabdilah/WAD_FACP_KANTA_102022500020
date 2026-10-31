<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PaketRental;

class PaketRentalController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Mengambil seluruh data dari tabel rental_mobil melalui model
        $paketRental = PaketRental::all();

        // Mengirim data ke view 'index.blade.php'
        return view('rental.index', compact('paketRental'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('rental.tambah');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        PaketRental::create($request->all());

        return redirect('/rental');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $paket = PaketRental::findOrFail($id);

        return view('rental.show', compact('paket'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $paket = PaketRental::findOrFail($id);

        return view('rental.edit', compact('paket'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $paket = PaketRental::findOrFail($id);
        $paket->update($request->all());

        return redirect('/rental');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $paket = PaketRental::findOrFail($id);
        $paket->delete();

        return redirect('/rental');
    }
}
