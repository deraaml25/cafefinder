@extends('layouts.admin')

@section('page-title', 'Kelola Kafe')
@section('page-description', 'Kelola semua data kafe')

@section('content')
<div class="card">
    <div class="card-body">
        <div class="top-bar">
            <form action="{{ route('admin.cafes.index') }}" method="GET" class="search-bar" style="flex: 1;">
                <input type="text" name="search" class="form-control" placeholder="Cari kafe..." value="{{ request('search') }}" style="min-width: auto;">
                <select name="status" style="min-width: 140px;">
                    <option value="">Semua Status</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Aktif</option>
                    <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Tidak Aktif</option>
                </select>
                <button type="submit" class="btn btn-secondary">
                    <i class="fas fa-search"></i>
                </button>
            </form>
            <a href="{{ route('admin.cafes.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i>
                Tambah Kafe
            </a>
        </div>

        <table class="table">
            <thead>
                <tr>
                    <th>Gambar</th>
                    <th>Nama</th>
                    <th>Kota</th>
                    <th>Harga</th>
                    <th>Rating</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($cafes as $cafe)
                <tr>
                    <td>
                        <img src="{{ $cafe->image ?? 'https://images.unsplash.com/photo-1554118811-1e0d58224f24?w=100' }}"
                             alt="{{ $cafe->name }}"
                             style="width: 56px; height: 56px; object-fit: cover; border-radius: 12px;">
                    </td>
                    <td>
                        <div style="font-weight: 600;">{{ $cafe->name }}</div>
                        <div style="font-size: 0.75rem; color: var(--gray-400);">{{ Str::limit($cafe->address, 30) }}</div>
                    </td>
                    <td>{{ $cafe->city }}</td>
                    <td>
                        <span class="badge badge-neutral">{{ $cafe->price_range }}</span>
                    </td>
                    <td>
                        <div style="display: flex; align-items: center; gap: 0.375rem;">
                            <i class="fas fa-star" style="color: #F59E0B; font-size: 0.75rem;"></i>
                            <span style="font-weight: 600;">{{ number_format($cafe->average_rating, 1) }}</span>
                            <span style="color: var(--gray-400); font-size: 0.75rem;">({{ $cafe->review_count }})</span>
                        </div>
                    </td>
                    <td>
                        @if($cafe->status === 'active')
                            <span class="badge badge-success">Aktif</span>
                        @else
                            <span class="badge badge-danger">Tidak Aktif</span>
                        @endif
                    </td>
                    <td>
                        <div class="actions">
                            <a href="{{ route('admin.cafes.show', $cafe) }}" class="btn btn-icon btn-ghost" title="Lihat">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('admin.cafes.edit', $cafe) }}" class="btn btn-icon btn-ghost" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.cafes.destroy', $cafe) }}" method="POST" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-icon btn-ghost" title="Hapus" onclick="return confirmDelete()" style="color: var(--danger);">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="text-align: center; padding: 4rem; color: var(--gray-400);">
                        <i class="fas fa-store" style="font-size: 3rem; margin-bottom: 1rem; opacity: 0.3;"></i>
                        <p>Belum ada data kafe</p>
                        <a href="{{ route('admin.cafes.create') }}" class="btn btn-primary btn-sm" style="margin-top: 1rem;">
                            <i class="fas fa-plus"></i>
                            Tambah Kafe
                        </a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

        {{ $cafes->links('vendor.pagination.custom') }}
    </div>
</div>
@endsection