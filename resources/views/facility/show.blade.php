<table class="table table-sm table-borderless mb-0 small">
    <tbody>
        <tr>
            <th class="text-muted fw-medium" style="width: 150px;">Nama Fasilitas</th>
            <td style="width: 10px;">:</td>
            <td class="fw-bold">{{ $facility->name }}</td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">Kategori</th>
            <td>:</td>
            <td class="fw-bold">{{ $facility->category }}</td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">Ikon</th>
            <td>:</td>
            <td class="fw-bold">
                @if ($facility->icon)
                    <i class="{{ $facility->icon }} me-1"></i> ({{ $facility->icon }})
                @else
                    -
                @endif
            </td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">Deskripsi</th>
            <td>:</td>
            <td class="fw-bold">{{ $facility->description ?: '-' }}</td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">Dibuat Pada</th>
            <td>:</td>
            <td class="fw-bold">{{ $facility->created_at?->translatedFormat('d F Y, H:i') ?? '-' }}</td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">Diperbarui Pada</th>
            <td>:</td>
            <td class="fw-bold">{{ $facility->updated_at?->translatedFormat('d F Y, H:i') ?? '-' }}</td>
        </tr>
    </tbody>
</table>
