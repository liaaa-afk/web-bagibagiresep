@extends('layouts.admin')

@section('title', 'Kelola Resep')

@section('page-title', 'Kelola Resep')
@section('breadcrumb', 'Resep')

@section('content')
<div class="card">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center">
            <h3 class="card-title">Daftar Resep</h3>
            <div class="d-flex align-items-center gap-3">
                <span class="badge bg-warning text-dark">
                    🔥 Trending: {{ \App\Models\Recipe::where('is_trending', true)->count() }}/4
                </span>
                <a href="{{ route('admin.recipes.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Tambah Resep Baru
                </a>
            </div>
        </div>
    </div>
    <!-- /.card-header -->
    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th style="width: 10px">#</th>
                    <th>Gambar</th>
                    <th>Judul</th>
                    <th>Asal</th>
                    <th>Metode</th>
                    <th>Kesulitan</th>
                    <th>Waktu</th>
                    <th style="width: 100px">Trending</th>
                    <th style="width: 150px">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recipes as $recipe)
                <tr>
                    <td>{{ $loop->iteration + ($recipes->currentPage() - 1) * $recipes->perPage() }}</td>
                    <td>
                        <img src="{{ $recipe->image_url }}?v={{ $recipe->updated_at->timestamp }}" alt="{{ $recipe->title }}" 
                             style="width: 80px; height: 60px; object-fit: cover; border-radius: 4px;"
                             onerror="this.src='https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=600&q=80'">
                    </td>
                    <td>{{ $recipe->title }}</td>
                    <td>
                        <span class="badge badge-{{ $recipe->origin === 'lokal' ? 'info' : 'warning' }}">
                            {{ $recipe->origin === 'lokal' ? 'Lokal' : 'Luar Negeri' }}
                        </span>
                    </td>
                    <td>{{ ucfirst($recipe->method) }}</td>
                    <td>
                        <span class="badge badge-{{ $recipe->difficulty === 'mudah' ? 'success' : ($recipe->difficulty === 'sedang' ? 'warning' : 'danger') }}">
                            {{ ucfirst($recipe->difficulty) }}
                        </span>
                    </td>
                    <td>{{ $recipe->prep_time }}</td>
                    <td class="text-center">
                        <form action="{{ route('admin.recipes.toggle-trending', $recipe->id) }}" method="POST" style="display: inline;">
                            @csrf
                            <div class="form-check d-inline-block">
                                <input 
                                    type="checkbox" 
                                    class="form-check-input" 
                                    id="trending-{{ $recipe->id }}"
                                    {{ $recipe->is_trending ? 'checked' : '' }}
                                    onchange="this.form.submit()"
                                    style="cursor: pointer; width: 20px; height: 20px;">
                                <label class="form-check-label" for="trending-{{ $recipe->id }}" style="cursor: pointer;">
                                    @if($recipe->is_trending)
                                        <span class="badge bg-warning text-dark">🔥</span>
                                    @endif
                                </label>
                            </div>
                        </form>
                    </td>
                    <td>
                        <a href="{{ route('admin.recipes.edit', $recipe) }}" class="btn btn-sm btn-primary">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('admin.recipes.destroy', $recipe) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus resep ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="text-center">Tidak ada resep.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <!-- /.card-body -->
    <div class="card-footer clearfix">
        {{ $recipes->links() }}
    </div>
</div>
@endsection

