@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('page-title', 'Dashboard')
@section('breadcrumb', 'Dashboard')

@section('content')
<!-- Small boxes (Stat box) -->
<div class="row">
  <div class="col-lg-3 col-6">
    <!-- small box -->
    <div class="small-box bg-info">
      <div class="inner">
        <h3>{{ $totalRecipes }}</h3>
        <p>Total Resep</p>
      </div>
      <div class="icon">
        <i class="fas fa-utensils"></i>
      </div>
      <a href="{{ route('admin.recipes.index') }}" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
    </div>
  </div>
  <!-- ./col -->
  <div class="col-lg-3 col-6">
    <!-- small box -->
    <div class="small-box bg-success">
      <div class="inner">
        <h3>{{ $totalIngredients }}</h3>
        <p>Bahan</p>
      </div>
      <div class="icon">
        <i class="fas fa-tags"></i>
      </div>
      <a href="{{ route('admin.ingredients.index') }}" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
    </div>
  </div>
  <!-- ./col -->
  <div class="col-lg-3 col-6">
    <!-- small box -->
    <div class="small-box bg-warning">
      <div class="inner">
        <h3>{{ $totalUsers }}</h3>
        <p>Pengguna</p>
      </div>
      <div class="icon">
        <i class="fas fa-users"></i>
      </div>
      <a href="{{ route('admin.users.index') }}" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
    </div>
  </div>
  <!-- ./col -->
  <div class="col-lg-3 col-6">
    <!-- small box -->
    <div class="small-box bg-danger">
      <div class="inner">
        <h3>{{ $totalFavorites }}</h3>
        <p>Resep Favorit</p>
      </div>
      <div class="icon">
        <i class="fas fa-heart"></i>
      </div>
      <a href="{{ route('favorite') }}" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
    </div>
  </div>
  <!-- ./col -->
</div>
<!-- /.row -->

<!-- Main row -->
<div class="row">
  <!-- Left col -->
  <section class="col-lg-7 connectedSortable">
    <!-- Recent Recipes -->
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">
          <i class="fas fa-utensils mr-1"></i>
          Resep Terbaru
        </h3>
        <div class="card-tools">
          <a href="{{ route('admin.recipes.index') }}" class="btn btn-sm btn-primary">
            Lihat Semua
          </a>
        </div>
      </div>
      <!-- /.card-header -->
      <div class="card-body">
        <table class="table table-striped">
          <thead>
            <tr>
              <th>No</th>
              <th>Nama Resep</th>
              <th>Asal</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            @forelse($recentRecipes as $recipe)
            <tr>
              <td>{{ $loop->iteration }}</td>
              <td>{{ $recipe->title }}</td>
              <td>
                <span class="badge badge-{{ $recipe->origin === 'lokal' ? 'info' : 'warning' }}">
                  {{ $recipe->origin === 'lokal' ? 'Lokal' : 'Luar' }}
                </span>
              </td>
              <td>
                <a href="{{ route('admin.recipes.edit', $recipe) }}" class="btn btn-sm btn-primary">
                  <i class="fas fa-edit"></i>
                </a>
              </td>
            </tr>
            @empty
            <tr>
              <td colspan="4" class="text-center">Belum ada resep.</td>
            </tr>
            @endforelse
          </tbody>
        </table>
      </div>
      <!-- /.card-body -->
    </div>
    <!-- /.card -->
  </section>
  <!-- /.Left col -->

  <!-- right col -->
  <section class="col-lg-5 connectedSortable">
    <!-- Quick Actions -->
    <div class="card bg-gradient-primary">
      <div class="card-header border-0">
        <h3 class="card-title">
          <i class="fas fa-bolt mr-1"></i>
          Quick Actions
        </h3>
      </div>
      <div class="card-body">
        <a href="{{ route('admin.recipes.create') }}" class="btn btn-light btn-block mb-2">
          <i class="fas fa-plus mr-2"></i>
          Tambah Resep Baru
        </a>
        <a href="{{ route('admin.ingredients.create') }}" class="btn btn-light btn-block mb-2">
          <i class="fas fa-tags mr-2"></i>
          Tambah Bahan Baru
        </a>
        <a href="{{ route('admin.ingredients.index') }}" class="btn btn-light btn-block mb-2">
          <i class="fas fa-list mr-2"></i>
          Kelola Bahan
        </a>
        <a href="{{ route('admin.users.index') }}" class="btn btn-light btn-block">
          <i class="fas fa-users mr-2"></i>
          Kelola Pengguna
        </a>
      </div>
    </div>
    <!-- /.card -->
  </section>
  <!-- right col -->
</div>
<!-- /.row (main row) -->
@endsection

@section('scripts')
<script>
  $(function () {
    // Initialize DataTables if needed
  });
</script>
@endsection
