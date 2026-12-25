<table class="table table-sm table-borderless mb-0 small">
    <tbody>
        <tr>
            <th class="text-muted fw-medium" style="width: 180px;">Kode Properti</th>
            <td style="width: 10px;">:</td>
            <td class="fw-bold">{{ $property->code }}</td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">Nama Properti</th>
            <td>:</td>
            <td class="fw-bold">{{ $property->name }}</td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">Pemilik Kos</th>
            <td>:</td>
            <td class="fw-bold">{{ $property->owner?->name ?? '-' }}</td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">Pengelola</th>
            <td>:</td>
            <td class="fw-bold">{{ $property->manager?->name ?? '-' }}</td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">Kota</th>
            <td>:</td>
            <td class="fw-bold">{{ $property->city }}</td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">Alamat</th>
            <td>:</td>
            <td class="fw-bold">{{ $property->address }}</td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">Tarif Dasar Listrik</th>
            <td>:</td>
            <td class="fw-bold">Rp {{ number_format((float) $property->default_electricity_rate, 0, ',', '.') }} / kWh</td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">Tarif Dasar Air</th>
            <td>:</td>
            <td class="fw-bold">Rp {{ number_format((float) $property->default_water_rate, 0, ',', '.') }} / m³</td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">Status</th>
            <td>:</td>
            <td class="fw-bold">{{ $property->is_active ? 'Aktif' : 'Nonaktif' }}</td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">Deskripsi</th>
            <td>:</td>
            <td class="fw-bold">{{ $property->description ?: '-' }}</td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">Dibuat Pada</th>
            <td>:</td>
            <td class="fw-bold">{{ $property->created_at?->translatedFormat('d F Y, H:i') ?? '-' }}</td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">Diperbarui Pada</th>
            <td>:</td>
            <td class="fw-bold">{{ $property->updated_at?->translatedFormat('d F Y, H:i') ?? '-' }}</td>
        </tr>
    </tbody>
</table>
