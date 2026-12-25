<?php

namespace App\Http\Controllers;

use App\Models\Facility;
use Illuminate\Http\Request;
use Throwable;

class FacilityController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('facility.index', [
            'title' => 'Fasilitas',
            'facilities' => Facility::latest()->get(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('facility.create', [
            'title' => 'Tambah Fasilitas',
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'icon' => ['nullable', 'string', 'max:100'],
            'category' => ['required', 'in:Kamar,Umum'],
            'description' => ['nullable', 'string'],
        ], [
            'name.required' => 'Nama fasilitas wajib diisi.',
            'name.max' => 'Nama fasilitas maksimal 255 karakter.',
            'icon.max' => 'Class ikon maksimal 100 karakter.',
            'category.required' => 'Kategori fasilitas wajib dipilih.',
            'category.in' => 'Kategori fasilitas tidak valid.',
        ]);

        try {
            Facility::create($validated);

            return redirect()->route('facility.index')->with('success', 'Fasilitas berhasil ditambahkan.');
        } catch (Throwable $e) {
            report($e);

            return back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat menyimpan fasilitas. Silakan coba lagi.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Facility $facility)
    {
        return view('facility.show', [
            'facility' => $facility,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Facility $facility)
    {
        return view('facility.edit', [
            'title' => 'Ubah Fasilitas',
            'facility' => $facility,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Facility $facility)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'icon' => ['nullable', 'string', 'max:100'],
            'category' => ['required', 'in:Kamar,Umum'],
            'description' => ['nullable', 'string'],
        ], [
            'name.required' => 'Nama fasilitas wajib diisi.',
            'name.max' => 'Nama fasilitas maksimal 255 karakter.',
            'icon.max' => 'Class ikon maksimal 100 karakter.',
            'category.required' => 'Kategori fasilitas wajib dipilih.',
            'category.in' => 'Kategori fasilitas tidak valid.',
        ]);

        try {
            $facility->update($validated);

            return redirect()->route('facility.index')->with('success', 'Fasilitas berhasil diperbarui.');
        } catch (Throwable $e) {
            report($e);

            return back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat memperbarui fasilitas. Silakan coba lagi.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Facility $facility)
    {
        try {
            $facility->delete();

            return redirect()->route('facility.index')->with('success', 'Fasilitas berhasil dihapus.');
        } catch (Throwable $e) {
            report($e);

            return back()->with('error', 'Terjadi kesalahan saat menghapus fasilitas. Silakan coba lagi.');
        }
    }
}
