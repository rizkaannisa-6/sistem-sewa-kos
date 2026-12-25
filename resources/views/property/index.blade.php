<x-app>

    <x-slot:title>{{ $title }}</x-slot>

    <div class="dash-card fw-bold">
        {{ $title }}
    </div>

    <div class="dash-card">

        @if (auth()->user()?->role === 'pemilik_kos')
            <a href="{{ route('property.create') }}" class="btn btn-brand mb-2">
                <i class="fa-solid fa-plus"></i>
                <span>Tambah</span>
            </a>
        @endif

        <div class="table-responsive">
            <table id="propertiesTable" class="table table-bordered dash-table datatable align-middle w-100">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode</th>
                        <th>Nama Properti</th>
                        <th>Kota</th>
                        <th>Pengelola</th>
                        <th>Status</th>
                        <th class="text-center no-sort">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($properties as $property)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td><span class="fw-semibold">{{ $property->code }}</span></td>
                            <td>{{ $property->name }}</td>
                            <td>{{ $property->city }}</td>
                            <td>{{ $property->manager?->name ?? '-' }}</td>
                            <td>
                                @if ($property->is_active)
                                    <span class="badge bg-success-subtle text-success border border-success-subtle">Aktif</span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle">Nonaktif</span>
                                @endif
                            </td>
                            <td class="text-center text-nowrap">
                                <div class="action-group">
                                    <button type="button" class="btn-action btn-action-detail" title="Detail"
                                        aria-label="Detail Properti Kos" data-bs-toggle="modal"
                                        data-bs-target="#detailModal"
                                        data-url="{{ route('property.show', $property->id) }}"
                                        data-title="Detail Properti Kos" data-size="lg">
                                        <i class="fa-solid fa-eye"></i>
                                    </button>
                                    @if (auth()->user()?->role === 'pemilik_kos')
                                        <a href="{{ route('property.edit', $property->id) }}"
                                            class="btn-action btn-action-edit" title="Ubah"
                                            aria-label="Ubah Properti Kos">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </a>
                                        <button type="button" class="btn-action btn-action-delete" title="Hapus"
                                            aria-label="Hapus Properti Kos" data-bs-toggle="modal"
                                            data-bs-target="#deleteModal"
                                            data-url="{{ route('property.destroy', $property->id) }}">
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
