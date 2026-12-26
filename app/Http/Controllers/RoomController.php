<?php

namespace App\Http\Controllers;

use App\Models\Facility;
use App\Models\Property;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Throwable;

class RoomController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $query = Room::with(['property', 'facilities'])->latest();

        if (auth()->user()->role === 'pengelola') {
            $query->whereHas('property', fn ($q) => $q->where('manager_id', auth()->id()));
        }

        return view('room.index', [
            'title' => 'Kamar Kos',
            'rooms' => $query->get(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('room.create', [
            'title' => 'Tambah Kamar Kos',
            'properties' => $this->accessibleProperties(),
            'facilities' => Facility::orderBy('category')->orderBy('name')->get(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $this->validateRoom($request);

        try {
            DB::transaction(function () use ($validated, $request) {
                $room = Room::create($validated);
                $room->facilities()->sync($request->input('facilities', []));
            });

            return redirect()->route('room.index')->with('success', 'Kamar kos berhasil ditambahkan.');
        } catch (Throwable $e) {
            report($e);

            return back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat menyimpan kamar kos. Silakan coba lagi.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Room $room)
    {
        $this->authorizeRoomAccess($room);

        $room->load(['property', 'facilities']);

        return view('room.show', [
            'room' => $room,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Room $room)
    {
        $this->authorizeRoomAccess($room);

        $room->load('facilities');

        return view('room.edit', [
            'title' => 'Ubah Kamar Kos',
            'room' => $room,
            'properties' => $this->accessibleProperties(),
            'facilities' => Facility::orderBy('category')->orderBy('name')->get(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Room $room)
    {
        $this->authorizeRoomAccess($room);

        $validated = $this->validateRoom($request, $room);

        try {
            DB::transaction(function () use ($room, $validated, $request) {
                $room->update($validated);
                $room->facilities()->sync($request->input('facilities', []));
            });

            return redirect()->route('room.index')->with('success', 'Kamar kos berhasil diperbarui.');
        } catch (Throwable $e) {
            report($e);

            return back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat memperbarui kamar kos. Silakan coba lagi.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Room $room)
    {
        $this->authorizeRoomAccess($room);

        try {
            $room->delete();

            return redirect()->route('room.index')->with('success', 'Kamar kos berhasil dihapus.');
        } catch (Throwable $e) {
            report($e);

            return back()->with('error', 'Terjadi kesalahan saat menghapus kamar kos. Silakan coba lagi.');
        }
    }

    /**
     * Ambil daftar properti yang dapat diakses oleh user saat ini.
     */
    private function accessibleProperties()
    {
        $query = Property::where('is_active', true)->orderBy('name');

        if (auth()->user()->role === 'pengelola') {
            $query->where('manager_id', auth()->id());
        }

        return $query->get();
    }

    /**
     * Pastikan pengelola hanya mengakses kamar pada properti kelolaannya.
     */
    private function authorizeRoomAccess(Room $room): void
    {
        if (auth()->user()->role === 'pengelola' && $room->property?->manager_id !== auth()->id()) {
            abort(403, 'Anda tidak memiliki akses ke kamar pada properti ini.');
        }
    }

    /**
     * Validasi input kamar untuk store dan update.
     */
    private function validateRoom(Request $request, ?Room $room = null): array
    {
        $propertyRule = Rule::exists('properties', 'id');

        if (auth()->user()->role === 'pengelola') {
            $propertyRule->where('manager_id', auth()->id());
        }

        $roomNumberUnique = Rule::unique('rooms', 'room_number')
            ->where('property_id', $request->input('property_id'));

        if ($room) {
            $roomNumberUnique->ignore($room->id);
        }

        $validated = $request->validate([
            'property_id' => ['required', $propertyRule],
            'room_number' => ['required', 'string', 'max:50', $roomNumberUnique],
            'floor' => ['required', 'integer', 'min:1'],
            'room_type' => ['required', 'string', 'max:100'],
            'area_sqm' => ['nullable', 'numeric', 'min:0'],
            'monthly_price' => ['required', 'numeric', 'min:0'],
            'status' => ['required', 'in:Tersedia,Terisi,Perbaikan,Dipesan'],
            'description' => ['nullable', 'string'],
            'facilities' => ['nullable', 'array'],
            'facilities.*' => ['exists:facilities,id'],
        ], [
            'property_id.required' => 'Properti kos wajib dipilih.',
            'property_id.exists' => 'Properti kos yang dipilih tidak valid atau bukan kelolaan Anda.',
            'room_number.required' => 'Nomor kamar wajib diisi.',
            'room_number.max' => 'Nomor kamar maksimal 50 karakter.',
            'room_number.unique' => 'Nomor kamar sudah terdaftar pada properti ini.',
            'floor.required' => 'Lantai wajib diisi.',
            'floor.integer' => 'Lantai harus berupa bilangan bulat.',
            'floor.min' => 'Lantai minimal 1.',
            'room_type.required' => 'Tipe kamar wajib diisi.',
            'room_type.max' => 'Tipe kamar maksimal 100 karakter.',
            'area_sqm.numeric' => 'Luas kamar harus berupa angka.',
            'area_sqm.min' => 'Luas kamar tidak boleh kurang dari 0.',
            'monthly_price.required' => 'Harga sewa bulanan wajib diisi.',
            'monthly_price.numeric' => 'Harga sewa bulanan harus berupa angka.',
            'monthly_price.min' => 'Harga sewa bulanan tidak boleh kurang dari 0.',
            'status.required' => 'Status kamar wajib dipilih.',
            'status.in' => 'Status kamar yang dipilih tidak valid.',
            'facilities.array' => 'Format fasilitas tidak valid.',
            'facilities.*.exists' => 'Terdapat fasilitas yang tidak valid.',
        ]);

        unset($validated['facilities']);

        return $validated;
    }
}
