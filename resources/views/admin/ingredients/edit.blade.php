@extends('layouts.admin')

@section('title', 'Edit Bahan')

@section('page-title', 'Edit Bahan')
@section('breadcrumb', 'Edit Bahan')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Form Edit Bahan</h3>
    </div>
    <!-- /.card-header -->
    <div class="card-body">
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.ingredients.update', $ingredient) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label for="name">Nama Bahan <span class="text-danger">*</span></label>
                <input type="text" class="form-control @error('name') is-invalid @enderror" 
                       id="name" name="name" value="{{ old('name', $ingredient->name) }}" 
                       placeholder="Contoh: Bawang Putih" required>
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Update Bahan
                </button>
                <a href="{{ route('admin.ingredients.index') }}" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Batal
                </a>
            </div>
        </form>
    </div>
    <!-- /.card-body -->
</div>
@endsection

