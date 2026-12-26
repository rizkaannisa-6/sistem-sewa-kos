<table class="table table-sm table-borderless mb-0 small">
    <tbody>
        <tr>
            <th class="text-muted fw-medium" style="width: 170px;">Properti Kos</th>
            <td style="width: 10px;">:</td>
            <td class="fw-bold">{{ $room->property?->name ?? '-' }}</td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">Nomor Kamar</th>
            <td>:</td>
            <td class="fw-bold">{{ $room->room_number }}</td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">Lantai</th>
            <td>:</td>
            <td class="fw-bold">Lantai {{ $room->floor }}</td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">Tipe Kamar</th>
            <td>:</td>
            <td class="fw-bold">{{ $room->room_type }}</td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">Luas Kamar</th>
            <td>:</td>
            <td class="fw-bold">{{ $room->area_sqm ? number_format((float) $room->area_sqm, 1, ',', '.') . ' m²' : '-' }}</td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">Harga Sewa / Bulan</th>
            <td>:</td>
            <td class="fw-bold">Rp {{ number_format((float) $room->monthly_price, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">Status</th>
            <td>:</td>
            <td class="fw-bold">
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
        </tr>
        <tr>
            <th class="text-muted fw-medium">Fasilitas</th>
            <td>:</td>
            <td class="fw-bold">
                @forelse ($room->facilities as $facility)
                    <span class="badge bg-light text-dark border me-1 mb-1">
                        @if ($facility->icon)
                            <i class="{{ $facility->icon }} me-1"></i>
                        @endif
                        {{ $facility->name }}
                    </span>
                @empty
                    -
                @endforelse
            </td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">Deskripsi</th>
            <td>:</td>
            <td class="fw-bold">{{ $room->description ?: '-' }}</td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">Dibuat Pada</th>
            <td>:</td>
            <td class="fw-bold">{{ $room->created_at?->translatedFormat('d F Y, H:i') ?? '-' }}</td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">Diperbarui Pada</th>
            <td>:</td>
            <td class="fw-bold">{{ $room->updated_at?->translatedFormat('d F Y, H:i') ?? '-' }}</td>
        </tr>
    </tbody>
</table>
