<x-app>

    <x-slot:title>{{ $title }}</x-slot>

    <div class="dash-card fw-bold">
        {{ $title }}
    </div>

    <div class="dash-card">

        <a href="{{ route('room.create') }}" class="btn btn-brand mb-2">
            <i class="fa-solid fa-plus"></i>
            <span>Tambah</span>
        </a>

        <div class="table-responsive">
            <table id="roomsTable" class="table table-bordered dash-table datatable align-middle w-100">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Properti Kos</th>
                        <th>No. Kamar</th>
                        <th>Lantai</th>
                        <th>Tipe</th>
                        <th>Harga / Bulan</th>
                        <th>Status</th>
                        <th class="text-center no-sort">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($rooms as $room)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $room->property?->name ?? '-' }}</td>
                            <td class="fw-semibold">{{ $room->room_number }}</td>
                            <td>Lantai {{ $room->floor }}</td>
                            <td>{{ $room->room_type }}</td>
                            <td>Rp {{ number_format((float) $room->monthly_price, 0, ',', '.') }}</td>
                            <td>
                                @php
                                    $statusBadge = match ($room->status) {
                                        'Tersedia' => 'bg-success-subtle text-success border border-success-subtle',
                                        'Terisi' => 'bg-primary-subtle text-primary-emphasis border border-primary-subtle',
                                        'Perbaikan' => 'bg-danger-subtle text-danger border border-danger-subtle',
                                        default => 'bg-warning-subtle text-warning-emphasis border border-warning-subtle',
                                    };
                                @endphp
                                <span class="badge {{ $statusBadge }}">{{ $room->status }}</span>
                            </td>
                            <td class="text-center text-nowrap">
                                <div class="action-group">
                                    <button type="button" class="btn-action btn-action-detail" title="Detail"
                                        aria-label="Detail Kamar Kos" data-bs-toggle="modal"
                                        data-bs-target="#detailModal"
                                        data-url="{{ route('room.show', $room->id) }}"
                                        data-title="Detail Kamar Kos" data-size="lg">
                                        <i class="fa-solid fa-eye"></i>
                                    </button>
                                    <a href="{{ route('room.edit', $room->id) }}" class="btn-action btn-action-edit"
                                        title="Ubah" aria-label="Ubah Kamar Kos">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>
                                    <button type="button" class="btn-action btn-action-delete" title="Hapus"
                                        aria-label="Hapus Kamar Kos" data-bs-toggle="modal"
                                        data-bs-target="#deleteModal"
                                        data-url="{{ route('room.destroy', $room->id) }}">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</x-app>
