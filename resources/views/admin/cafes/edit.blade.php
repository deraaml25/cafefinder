@extends('layouts.admin')

@section('page-title', 'Edit Kafe: ' . $cafe->name)
@section('page-description', 'Perbarui data kafe')

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.cafes.update', $cafe) }}" method="POST">
            @csrf
            @method('PUT')

            <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 1.5rem;">
                <div class="form-group" style="grid-column: span 2;">
                    <label class="form-label">Nama Kafe *</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $cafe->name) }}" required>
                </div>

                <div class="form-group" style="grid-column: span 2;">
                    <label class="form-label">Alamat *</label>
                    <textarea name="address" class="form-control" rows="2" required>{{ old('address', $cafe->address) }}</textarea>
                </div>

                <div class="form-group">
                    <label class="form-label">Kota *</label>
                    <input type="text" name="city" class="form-control" value="{{ old('city', $cafe->city) }}" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Telepon</label>
                    <input type="text" name="phone" class="form-control" value="{{ old('phone', $cafe->phone) }}">
                </div>

                <div class="form-group">
                    <label class="form-label">Latitude</label>
                    <input type="text" name="latitude" class="form-control" value="{{ old('latitude', $cafe->latitude) }}">
                </div>

                <div class="form-group">
                    <label class="form-label">Longitude</label>
                    <input type="text" name="longitude" class="form-control" value="{{ old('longitude', $cafe->longitude) }}">
                </div>

                <div class="form-group">
                    <label class="form-label">Range Harga *</label>
                    <select name="price_range" class="form-control" required>
                        <option value="<Rp25.000" {{ $cafe->price_range === '<Rp25.000' ? 'selected' : '' }}>&lt;Rp25.000</option>
                        <option value="Rp25.000-Rp50.000" {{ $cafe->price_range === 'Rp25.000-Rp50.000' ? 'selected' : '' }}>Rp25.000-Rp50.000</option>
                        <option value="Rp50.000-Rp100.000" {{ $cafe->price_range === 'Rp50.000-Rp100.000' ? 'selected' : '' }}>Rp50.000-Rp100.000</option>
                        <option value=">Rp100.000" {{ $cafe->price_range === '>Rp100.000' ? 'selected' : '' }}>&gt;Rp100.000</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-control">
                        <option value="active" {{ $cafe->status === 'active' ? 'selected' : '' }}>Aktif</option>
                        <option value="inactive" {{ $cafe->status === 'inactive' ? 'selected' : '' }}>Tidak Aktif</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">Jam Buka</label>
                    <input type="text" name="opening_hours" class="form-control" value="{{ old('opening_hours', $cafe->opening_hours) }}">
                </div>

                <div class="form-group">
                    <label class="form-label">URL Gambar</label>
                    <input type="url" name="image" class="form-control" value="{{ old('image', $cafe->image) }}">
                </div>

                <div class="form-group" style="grid-column: span 2;">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="description" class="form-control" rows="3">{{ old('description', $cafe->description) }}</textarea>
                </div>

                <div class="form-group" style="grid-column: span 2;">
                    <label class="form-label">Fasilitas</label>
                    <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 0.75rem;">
                        @foreach($facilities as $facility)
                        <label class="form-check">
                            <input type="checkbox" name="facilities[]" value="{{ $facility->id }}"
                                   {{ in_array($facility->id, $selectedFacilities) ? 'checked' : '' }}>
                            <span>{{ $facility->name }}</span>
                        </label>
                        @endforeach
                    </div>
                </div>
            </div>

            <div style="display: flex; gap: 1rem; margin-top: 2rem; padding-top: 1.5rem; border-top: 1px solid var(--gray-100);">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i>
                    Perbarui
                </button>
                <a href="{{ route('admin.cafes.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i>
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection