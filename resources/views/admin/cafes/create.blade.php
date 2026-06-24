@extends('layouts.admin')

@section('page-title', 'Tambah Kafe Baru')
@section('page-description', 'Tambahkan data kafe baru')

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.cafes.store') }}" method="POST">
            @csrf

            <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 1.5rem;">
                <div class="form-group" style="grid-column: span 2;">
                    <label class="form-label">Nama Kafe *</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name') }}" placeholder="Masukkan nama kafe" required>
                </div>

                <div class="form-group" style="grid-column: span 2;">
                    <label class="form-label">Alamat *</label>
                    <textarea name="address" class="form-control" rows="2" placeholder="Masukkan alamat lengkap" required>{{ old('address') }}</textarea>
                </div>

                <div class="form-group">
                    <label class="form-label">Kota *</label>
                    <input type="text" name="city" class="form-control" value="{{ old('city') }}" placeholder="Contoh: Jakarta" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Telepon</label>
                    <input type="text" name="phone" class="form-control" value="{{ old('phone') }}" placeholder="021-xxxxxxx">
                </div>

                <div class="form-group" style="grid-column: span 2;">
                    <label class="form-label">Lokasi di Peta *</label>
                    <div id="mapPicker" style="height: 380px; width: 100%; border-radius: 14px; border: 1.5px solid var(--gray-200); overflow: hidden; z-index: 0;"></div>
                    <p style="font-size: 0.75rem; color: var(--gray-500); margin-top: 0.5rem;">
                        <i class="fas fa-map-marker-alt"></i>
                        Klik pada peta untuk menentukan lokasi kafe, atau drag marker untuk mengubah posisi.
                    </p>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem; margin-top: 0.75rem;">
                        <div>
                            <label class="form-label" style="font-size: 0.75rem; color: var(--gray-500);">Latitude</label>
                            <input type="text" name="latitude" id="latitude" class="form-control" value="{{ old('latitude', '-6.2088') }}" placeholder="-6.2088" required readonly>
                        </div>
                        <div>
                            <label class="form-label" style="font-size: 0.75rem; color: var(--gray-500);">Longitude</label>
                            <input type="text" name="longitude" id="longitude" class="form-control" value="{{ old('longitude', '106.8456') }}" placeholder="106.8456" required readonly>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Range Harga *</label>
                    <select name="price_range" class="form-control" required>
                        <option value="<Rp25.000" {{ old('price_range') === '<Rp25.000' ? 'selected' : '' }}>&lt;Rp25.000</option>
                        <option value="Rp25.000-Rp50.000" {{ old('price_range') === 'Rp25.000-Rp50.000' ? 'selected' : '' }}>Rp25.000-Rp50.000</option>
                        <option value="Rp50.000-Rp100.000" {{ old('price_range') === 'Rp50.000-Rp100.000' ? 'selected' : '' }}>Rp50.000-Rp100.000</option>
                        <option value=">Rp100.000" {{ old('price_range') === '>Rp100.000' ? 'selected' : '' }}>&gt;Rp100.000</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">Status *</label>
                    <select name="status" class="form-control" required>
                        <option value="active" {{ old('status', 'pending') === 'active' ? 'selected' : '' }}>Aktif</option>
                        <option value="pending" {{ old('status', 'pending') === 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="inactive" {{ old('status', 'pending') === 'inactive' ? 'selected' : '' }}>Tidak Aktif</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">Jam Buka</label>
                    <input type="text" name="opening_hours" class="form-control" value="{{ old('opening_hours') }}" placeholder="08:00 - 22:00">
                </div>

                <div class="form-group" style="grid-column: span 2;">
                    <label class="form-label">URL Gambar</label>
                    <input type="url" name="image" class="form-control" value="{{ old('image') }}" placeholder="https://contoh.com/gambar.jpg">
                </div>

                <div class="form-group" style="grid-column: span 2;">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="description" class="form-control" rows="3" placeholder="Jelaskan tentang kafe ini...">{{ old('description') }}</textarea>
                </div>

                <div class="form-group" style="grid-column: span 2;">
                    <label class="form-label">Fasilitas</label>
                    <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 0.75rem;">
                        @foreach($facilities as $facility)
                        <label class="form-check">
                            <input type="checkbox" name="facilities[]" value="{{ $facility->id }}"
                                   {{ is_array(old('facilities')) && in_array($facility->id, old('facilities')) ? 'checked' : '' }}>
                            <span>{{ $facility->name }}</span>
                        </label>
                        @endforeach
                    </div>
                </div>
            </div>

            <div style="display: flex; gap: 1rem; margin-top: 2rem; padding-top: 1.5rem; border-top: 1px solid var(--gray-100);">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i>
                    Simpan
                </button>
                <a href="{{ route('admin.cafes.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i>
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var defaultLat = parseFloat(document.getElementById('latitude').value) || -6.2088;
    var defaultLng = parseFloat(document.getElementById('longitude').value) || 106.8456;

    var map = L.map('mapPicker').setView([defaultLat, defaultLng], 13);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    var marker = L.marker([defaultLat, defaultLng], { draggable: true }).addTo(map);

    function updateCoords(lat, lng) {
        marker.setLatLng([lat, lng]);
        document.getElementById('latitude').value = lat.toFixed(7);
        document.getElementById('longitude').value = lng.toFixed(7);
        map.panTo([lat, lng]);
    }

    map.on('click', function (e) {
        updateCoords(e.latlng.lat, e.latlng.lng);
    });

    marker.on('dragend', function (e) {
        var pos = marker.getLatLng();
        document.getElementById('latitude').value = pos.lat.toFixed(7);
        document.getElementById('longitude').value = pos.lng.toFixed(7);
    });

    map.invalidateSize();
});
</script>
@endsection