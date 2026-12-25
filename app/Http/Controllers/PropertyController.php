<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Throwable;

class PropertyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $query = Property::with(['owner', 'manager'])->latest();

        if (auth()->user()->role === 'pengelola') {
            $query->where('manager_id', auth()->id());
        }

        return view('property.index', [
            'title' => 'Properti Kos',
            'properties' => $query->get(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('property.create', [
            'title' => 'Tambah Properti Kos',
            'owners' => User::where('role', 'pemilik_kos')->orderBy('name')->get(),
            'managers' => User::where('role', 'pengelola')->orderBy('name')->get(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'owner_id' => ['required', Rule::exists('users', 'id')->where('role', 'pemilik_kos')],
            'manager_id' => ['nullable', Rule::exists('users', 'id')->where('role', 'pengelola')],
            'code' => ['required', 'string', 'max:50', 'unique:properties,code'],
            'name' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string'],
            'city' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'default_electricity_rate' => ['required', 'numeric', 'min:0'],
            'default_water_rate' => ['required', 'numeric', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'owner_id.required' => 'Pemilik kos wajib dipilih.',
            'owner_id.exists' => 'Pemilik kos yang dipilih tidak valid.',
            'manager_id.exists' => 'Pengelola yang dipilih tidak valid.',
            'code.required' => 'Kode properti wajib diisi.',
            'code.max' => 'Kode properti maksimal 50 karakter.',
            'code.unique' => 'Kode properti sudah terdaftar.',
            'name.required' => 'Nama properti wajib diisi.',
            'name.max' => 'Nama properti maksimal 255 karakter.',
            'address.required' => 'Alamat lengkap wajib diisi.',
            'city.required' => 'Kota wajib diisi.',
            'city.max' => 'Nama kota maksimal 100 karakter.',
            'default_electricity_rate.required' => 'Tarif dasar listrik wajib diisi.',
            'default_electricity_rate.numeric' => 'Tarif dasar listrik harus berupa angka.',
            'default_electricity_rate.min' => 'Tarif dasar listrik tidak boleh kurang dari 0.',
            'default_water_rate.required' => 'Tarif dasar air wajib diisi.',
            'default_water_rate.numeric' => 'Tarif dasar air harus berupa angka.',
            'default_water_rate.min' => 'Tarif dasar air tidak boleh kurang dari 0.',
        ]);

        try {
            $validated['is_active'] = $request->boolean('is_active');

            Property::create($validated);

            return redirect()->route('property.index')->with('success', 'Properti kos berhasil ditambahkan.');
        } catch (Throwable $e) {
            report($e);

            return back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat menyimpan properti kos. Silakan coba lagi.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Property $property)
    {
        if (auth()->user()->role === 'pengelola' && $property->manager_id !== auth()->id()) {
            abort(403, 'Anda tidak memiliki akses ke properti ini.');
        }

        $property->load(['owner', 'manager']);

        return view('property.show', [
            'property' => $property,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Property $property)
    {
        return view('property.edit', [
            'title' => 'Ubah Properti Kos',
            'property' => $property,
            'owners' => User::where('role', 'pemilik_kos')->orderBy('name')->get(),
            'managers' => User::where('role', 'pengelola')->orderBy('name')->get(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Property $property)
    {
        $validated = $request->validate([
            'owner_id' => ['required', Rule::exists('users', 'id')->where('role', 'pemilik_kos')],
            'manager_id' => ['nullable', Rule::exists('users', 'id')->where('role', 'pengelola')],
            'code' => ['required', 'string', 'max:50', Rule::unique('properties', 'code')->ignore($property->id)],
            'name' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string'],
            'city' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'default_electricity_rate' => ['required', 'numeric', 'min:0'],
            'default_water_rate' => ['required', 'numeric', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'owner_id.required' => 'Pemilik kos wajib dipilih.',
            'owner_id.exists' => 'Pemilik kos yang dipilih tidak valid.',
            'manager_id.exists' => 'Pengelola yang dipilih tidak valid.',
            'code.required' => 'Kode properti wajib diisi.',
            'code.max' => 'Kode properti maksimal 50 karakter.',
            'code.unique' => 'Kode properti sudah terdaftar.',
            'name.required' => 'Nama properti wajib diisi.',
            'name.max' => 'Nama properti maksimal 255 karakter.',
            'address.required' => 'Alamat lengkap wajib diisi.',
            'city.required' => 'Kota wajib diisi.',
            'city.max' => 'Nama kota maksimal 100 karakter.',
            'default_electricity_rate.required' => 'Tarif dasar listrik wajib diisi.',
            'default_electricity_rate.numeric' => 'Tarif dasar listrik harus berupa angka.',
            'default_electricity_rate.min' => 'Tarif dasar listrik tidak boleh kurang dari 0.',
            'default_water_rate.required' => 'Tarif dasar air wajib diisi.',
            'default_water_rate.numeric' => 'Tarif dasar air harus berupa angka.',
            'default_water_rate.min' => 'Tarif dasar air tidak boleh kurang dari 0.',
        ]);

        try {
            $validated['is_active'] = $request->boolean('is_active');

            $property->update($validated);

            return redirect()->route('property.index')->with('success', 'Properti kos berhasil diperbarui.');
        } catch (Throwable $e) {
            report($e);

            return back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat memperbarui properti kos. Silakan coba lagi.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Property $property)
    {
        try {
            $property->delete();

            return redirect()->route('property.index')->with('success', 'Properti kos berhasil dihapus.');
        } catch (Throwable $e) {
            report($e);

            return back()->with('error', 'Terjadi kesalahan saat menghapus properti kos. Silakan coba lagi.');
        }
    }
}
