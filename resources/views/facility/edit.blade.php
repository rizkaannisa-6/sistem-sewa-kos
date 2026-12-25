<x-app>

    <x-slot:title>{{ $title }}</x-slot>

    <div class="dash-card fw-bold">
        {{ $title }}
    </div>

    <div class="dash-card">
        <form class="form dash-form" action="{{ route('facility.update', $facility->id) }}" method="post">
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-md-6">
                    <label for="inputName" class="form-label">Nama Fasilitas <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('name') is-invalid @enderror" id="inputName"
                        name="name" value="{{ old('name', $facility->name) }}" placeholder="Contoh: AC, Wi-Fi"
                        required data-parsley-required-message="Nama fasilitas wajib diisi." />
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-3">
                    <label for="inputCategory" class="form-label">Kategori <span class="text-danger">*</span></label>
                    <select class="form-select @error('category') is-invalid @enderror" id="inputCategory"
                        name="category" required data-parsley-required-message="Kategori fasilitas wajib dipilih.">
                        <option value="">-- Pilih Kategori --</option>
                        <option value="Kamar" @selected(old('category', $facility->category) == 'Kamar')>Kamar</option>
                        <option value="Umum" @selected(old('category', $facility->category) == 'Umum')>Umum</option>
                    </select>
                    @error('category')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-3">
                    <label for="inputIcon" class="form-label">Class Ikon (Font Awesome)</label>
                    <input type="text" class="form-control @error('icon') is-invalid @enderror" id="inputIcon"
                        name="icon" value="{{ old('icon', $facility->icon) }}"
                        placeholder="Contoh: fa-solid fa-wifi" />
                    @error('icon')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <label for="inputDescription" class="form-label">Deskripsi</label>
                    <textarea class="form-control @error('description') is-invalid @enderror" id="inputDescription"
                        name="description" rows="2" placeholder="Keterangan tambahan fasilitas (opsional)">{{ old('description', $facility->description) }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="dash-form-actions">
                <a href="{{ route('facility.index') }}" class="btn btn-cancel">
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
