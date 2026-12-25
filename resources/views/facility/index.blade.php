<x-app>

    <x-slot:title>{{ $title }}</x-slot>

    <div class="dash-card fw-bold">
        {{ $title }}
    </div>

    <div class="dash-card">

        @if (auth()->user()?->role === 'pemilik_kos')
            <a href="{{ route('facility.create') }}" class="btn btn-brand mb-2">
                <i class="fa-solid fa-plus"></i>
                <span>Tambah</span>
            </a>
        @endif

        <div class="table-responsive">
            <table id="facilitiesTable" class="table table-bordered dash-table datatable align-middle w-100">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Ikon</th>
                        <th>Nama Fasilitas</th>
                        <th>Kategori</th>
                        <th class="text-center no-sort">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($facilities as $facility)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td class="text-center">
                                @if ($facility->icon)
                                    <i class="{{ $facility->icon }}"></i>
                                @else
                                    -
                                @endif
                            </td>
                            <td>{{ $facility->name }}</td>
                            <td>
                                @php
                                    $catBadge = $facility->category === 'Kamar'
                                        ? 'bg-primary-subtle text-primary-emphasis border border-primary-subtle'
                                        : 'bg-info-subtle text-info-emphasis border border-info-subtle';
                                @endphp
                                <span class="badge {{ $catBadge }}">{{ $facility->category }}</span>
                            </td>
                            <td class="text-center text-nowrap">
                                <div class="action-group">
                                    <button type="button" class="btn-action btn-action-detail" title="Detail"
                                        aria-label="Detail Fasilitas" data-bs-toggle="modal"
                                        data-bs-target="#detailModal"
                                        data-url="{{ route('facility.show', $facility->id) }}"
                                        data-title="Detail Fasilitas" data-size="lg">
                                        <i class="fa-solid fa-eye"></i>
                                    </button>
                                    @if (auth()->user()?->role === 'pemilik_kos')
                                        <a href="{{ route('facility.edit', $facility->id) }}"
                                            class="btn-action btn-action-edit" title="Ubah"
                                            aria-label="Ubah Fasilitas">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </a>
                                        <button type="button" class="btn-action btn-action-delete" title="Hapus"
                                            aria-label="Hapus Fasilitas" data-bs-toggle="modal"
                                            data-bs-target="#deleteModal"
                                            data-url="{{ route('facility.destroy', $facility->id) }}">
                                            <i class="fa-solid fa-trash-can"></i>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</x-app>
