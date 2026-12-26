<x-app>

    <x-slot:title>{{ $title }}</x-slot>

    <div class="dash-card fw-bold">
        {{ $title }}
    </div>

    <div class="dash-card">
        <form class="form dash-form" action="{{ route('room.update', $room->id) }}" method="post">
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-md-6">
                    <label for="inputProperty" class="form-label">Properti Kos <span class="text-danger">*</span></label>
                    <select class="form-select select2-default @error('property_id') is-invalid @enderror"
                        id="inputProperty" name="property_id" required
                        data-parsley-required-message="Properti kos wajib dipilih.">
                        <option value="">-- Pilih Properti Kos --</option>
                        @foreach ($properties as $property)
                            <option value="{{ $property->id }}" @selected(old('property_id', $room->property_id) == $property->id)>
                                {{ $property->code }} — {{ $property->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('property_id')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-3">
                    <label for="inputRoomNumber" class="form-label">Nomor Kamar <span
                            class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('room_number') is-invalid @enderror"
                        id="inputRoomNumber" name="room_number" value="{{ old('room_number', $room->room_number) }}"
                        placeholder="Contoh: A-01" required
                        data-parsley-required-message="Nomor kamar wajib diisi." />
                    @error('room_number')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-3">
                    <label for="inputFloor" class="form-label">Lantai <span class="text-danger">*</span></label>
                    <input type="number" min="1" class="form-control @error('floor') is-invalid @enderror"
                        id="inputFloor" name="floor" value="{{ old('floor', $room->floor) }}" required
                        data-parsley-required-message="Lantai wajib diisi." />
                    @error('floor')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label for="inputRoomType" class="form-label">Tipe Kamar <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('room_type') is-invalid @enderror"
                        id="inputRoomType" name="room_type" value="{{ old('room_type', $room->room_type) }}"
                        placeholder="Contoh: VIP AC / Reguler" required
                        data-parsley-required-message="Tipe kamar wajib diisi." />
                    @error('room_type')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-3">
                    <label for="inputAreaSqm" class="form-label">Luas Kamar (m²)</label>
                    <input type="number" step="0.01" min="0"
                        class="form-control @error('area_sqm') is-invalid @enderror" id="inputAreaSqm" name="area_sqm"
                        value="{{ old('area_sqm', $room->area_sqm) }}" placeholder="Contoh: 12" />
                    @error('area_sqm')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-3">
                    <label for="inputMonthlyPrice" class="form-label">Harga Sewa / Bulan (Rp) <span
                            class="text-danger">*</span></label>
                    <input type="number" step="1000" min="0"
                        class="form-control @error('monthly_price') is-invalid @enderror" id="inputMonthlyPrice"
                        name="monthly_price" value="{{ old('monthly_price', $room->monthly_price) }}"
                        placeholder="Contoh: 1500000" required
                        data-parsley-required-message="Harga sewa bulanan wajib diisi." />
                    @error('monthly_price')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-2">
                    <label for="inputStatus" class="form-label">Status <span class="text-danger">*</span></label>
                    <select class="form-select @error('status') is-invalid @enderror" id="inputStatus" name="status"
                        required data-parsley-required-message="Status kamar wajib dipilih.">
                        @foreach (['Tersedia', 'Terisi', 'Perbaikan', 'Dipesan'] as $status)
                            <option value="{{ $status }}" @selected(old('status', $room->status) == $status)>
                                {{ $status }}
                            </option>
                        @endforeach
                    </select>
                    @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <label for="inputFacilities" class="form-label">Fasilitas Kamar</label>
                    <select class="form-select select2-default @error('facilities') is-invalid @enderror"
                        id="inputFacilities" name="facilities[]" multiple="multiple"
                        data-placeholder="Pilih fasilitas kamar (opsional)">
                        @php $selectedFacilities = old('facilities', $room->facilities->pluck('id')->all()); @endphp
                        @foreach ($facilities as $facility)
                            <option value="{{ $facility->id }}" @selected(in_array($facility->id, $selectedFacilities))>
                                {{ $facility->name }} ({{ $facility->category }})
                            </option>
                        @endforeach
                    </select>
                    @error('facilities')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                    @error('facilities.*')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <label for="inputDescription" class="form-label">Deskripsi</label>
                    <textarea class="form-control @error('description') is-invalid @enderror" id="inputDescription"
                        name="description" rows="2" placeholder="Keterangan tambahan kamar (opsional)">{{ old('description', $room->description) }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="dash-form-actions">
                <a href="{{ route('room.index') }}" class="btn btn-cancel">
                    <i class="fa-solid fa-xmark"></i>
                    <span>Batal</span>
                </a>
                <button type="submit" class="btn btn-brand">
                    <i class="fa-solid fa-floppy-disk"></i>
                    <span>Simpan</span>
                </button>
            </div>
        </form>
    </div>

</x-app>
