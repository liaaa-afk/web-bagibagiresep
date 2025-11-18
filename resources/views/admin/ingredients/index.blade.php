@extends('layouts.admin')

@section('title', 'Kelola Bahan')

@section('page-title', 'Kelola Bahan')
@section('breadcrumb', 'Bahan')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Daftar Bahan</h3>
        <div class="card-tools">
            <a href="{{ route('admin.ingredients.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Tambah Bahan Baru
            </a>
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
                    <th>Nama Bahan</th>
                    <th>Digunakan di</th>
                    <th style="width: 150px">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($ingredients as $ingredient)
                <tr>
                    <td>{{ $loop->iteration + ($ingredients->currentPage() - 1) * $ingredients->perPage() }}</td>
                    <td>{{ $ingredient->name }}</td>
                    <td>{{ $ingredient->recipes_count }} resep</td>
                    <td>
                        <a href="{{ route('admin.ingredients.edit', $ingredient) }}" class="btn btn-sm btn-primary">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('admin.ingredients.destroy', $ingredient) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus bahan ini?');">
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
                    <td colspan="4" class="text-center">Tidak ada bahan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <!-- /.card-body -->
    <div class="card-footer clearfix">
        {{ $ingredients->links() }}
    </div>
</div>
@endsection

