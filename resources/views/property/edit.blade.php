<x-app>

    <x-slot:title>{{ $title }}</x-slot>

    <div class="dash-card fw-bold">
        {{ $title }}
    </div>

    <div class="dash-card">
        <form class="form dash-form" action="{{ route('property.update', $property->id) }}" method="post">
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-md-4">
                    <label for="inputCode" class="form-label">Kode Properti <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('code') is-invalid @enderror" id="inputCode"
                        name="code" value="{{ old('code', $property->code) }}" placeholder="Contoh: KOS-01" required
                        data-parsley-required-message="Kode properti wajib diisi." />
                    @error('code')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-8">
                    <label for="inputName" class="form-label">Nama Properti <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('name') is-invalid @enderror" id="inputName"
                        name="name" value="{{ old('name', $property->name) }}" placeholder="Masukkan nama kos" required
                        data-parsley-required-message="Nama properti wajib diisi." />
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="inputOwner" class="form-label">Pemilik Kos <span class="text-danger">*</span></label>
                    <select class="form-select select2-default @error('owner_id') is-invalid @enderror" id="inputOwner"
                        name="owner_id" required data-parsley-required-message="Pemilik kos wajib dipilih.">
                        <option value="">-- Pilih Pemilik Kos --</option>
                        @foreach ($owners as $owner)
                            <option value="{{ $owner->id }}" @selected(old('owner_id', $property->owner_id) == $owner->id)>
                                {{ $owner->name }} ({{ $owner->email }})
                            </option>
                        @endforeach
                    </select>
                    @error('owner_id')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="inputManager" class="form-label">Pengelola</label>
                    <select class="form-select select2-default @error('manager_id') is-invalid @enderror"
                        id="inputManager" name="manager_id">
                        <option value="">-- Pilih Pengelola (Opsional) --</option>
                        @foreach ($managers as $manager)
                            <option value="{{ $manager->id }}" @selected(old('manager_id', $property->manager_id) == $manager->id)>
                                {{ $manager->name }} ({{ $manager->email }})
                            </option>
                        @endforeach
                    </select>
                    @error('manager_id')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label for="inputCity" class="form-label">Kota <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('city') is-invalid @enderror" id="inputCity"
                        name="city" value="{{ old('city', $property->city) }}" placeholder="Contoh: Makassar" required
                        data-parsley-required-message="Kota wajib diisi." />
                    @error('city')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label for="inputElectricityRate" class="form-label">Tarif Dasar Listrik (Rp/kWh) <span
                            class="text-danger">*</span></label>
                    <input type="number" step="0.01" min="0"
                        class="form-control @error('default_electricity_rate') is-invalid @enderror"
                        id="inputElectricityRate" name="default_electricity_rate"
                        value="{{ old('default_electricity_rate', $property->default_electricity_rate) }}" required
                        data-parsley-required-message="Tarif dasar listrik wajib diisi." />
                    @error('default_electricity_rate')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label for="inputWaterRate" class="form-label">Tarif Dasar Air (Rp/m³) <span
                            class="text-danger">*</span></label>
                    <input type="number" step="0.01" min="0"
                        class="form-control @error('default_water_rate') is-invalid @enderror" id="inputWaterRate"
                        name="default_water_rate" value="{{ old('default_water_rate', $property->default_water_rate) }}"
                        required data-parsley-required-message="Tarif dasar air wajib diisi." />
                    @error('default_water_rate')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <label for="inputAddress" class="form-label">Alamat Lengkap <span class="text-danger">*</span></label>
                    <textarea class="form-control @error('address') is-invalid @enderror" id="inputAddress" name="address"
                        rows="2" placeholder="Masukkan alamat lengkap properti" required
                        data-parsley-required-message="Alamat lengkap wajib diisi.">{{ old('address', $property->address) }}</textarea>
                    @error('address')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <label for="inputDescription" class="form-label">Deskripsi</label>
                    <textarea class="form-control @error('description') is-invalid @enderror" id="inputDescription"
                        name="description" rows="2" placeholder="Deskripsi singkat properti (opsional)">{{ old('description', $property->description) }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="inputIsActive" name="is_active" value="1"
                            @checked(old('is_active', $property->is_active)) />
                        <label class="form-check-label" for="inputIsActive">
                            Properti Aktif
                        </label>
                    </div>
                </div>
            </div>

            <div class="dash-form-actions">
                <a href="{{ route('property.index') }}" class="btn btn-cancel">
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
