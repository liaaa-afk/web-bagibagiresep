@extends('layouts.admin')

@section('title', 'Edit Resep')

@section('page-title', 'Edit Resep')
@section('breadcrumb', 'Edit Resep')

@section('styles')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
    .image-preview {
        max-width: 100%;
        max-height: 400px;
        border-radius: 8px;
        margin-top: 10px;
    }
    .ingredient-row, .step-row {
        margin-bottom: 10px;
    }
</style>
@endsection

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Form Edit Resep</h3>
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

        <form action="{{ route('admin.recipes.update', $recipe) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="row">
                <!-- Left Column: Image Upload -->
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="image">Gambar Resep</label>
                        <div class="custom-file">
                            <input type="file" class="custom-file-input" id="image" name="image" accept="image/*" onchange="previewImage(this)">
                            <label class="custom-file-label" for="image">Pilih gambar baru</label>
                        </div>
                        @if($recipe->image)
                            <img src="{{ $recipe->image_url }}?v={{ $recipe->updated_at->timestamp }}" alt="{{ $recipe->title }}" 
                                 class="image-preview" id="currentImage" 
                                 onerror="this.style.display='none'; document.getElementById('imagePreview').style.display='block';">
                            <img id="imagePreview" class="image-preview" style="display: none;" alt="Preview">
                        @else
                            <img id="imagePreview" class="image-preview" style="display: none;" alt="Preview">
                        @endif
                    </div>
                </div>

                <!-- Right Column: Form Fields -->
                <div class="col-md-8">
                    <div class="form-group">
                        <label for="title">Judul Resep <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('title') is-invalid @enderror" 
                               id="title" name="title" value="{{ old('title', $recipe->title) }}" required>
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="description">Deskripsi</label>
                        <textarea class="form-control" id="description" name="description" rows="3">{{ old('description', $recipe->description) }}</textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="origin">Asal Makanan <span class="text-danger">*</span></label>
                                <select class="form-control @error('origin') is-invalid @enderror" id="origin" name="origin" required>
                                    <option value="lokal" {{ old('origin', $recipe->origin) == 'lokal' ? 'selected' : '' }}>Lokal</option>
                                    <option value="luar" {{ old('origin', $recipe->origin) == 'luar' ? 'selected' : '' }}>Luar Negeri</option>
                                </select>
                                @error('origin')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="method">Metode Memasak <span class="text-danger">*</span></label>
                                <select class="form-control @error('method') is-invalid @enderror" id="method" name="method" required>
                                    <option value="goreng" {{ old('method', $recipe->method) == 'goreng' ? 'selected' : '' }}>Goreng</option>
                                    <option value="rebus" {{ old('method', $recipe->method) == 'rebus' ? 'selected' : '' }}>Rebus</option>
                                    <option value="panggang" {{ old('method', $recipe->method) == 'panggang' ? 'selected' : '' }}>Panggang</option>
                                    <option value="bakar" {{ old('method', $recipe->method) == 'bakar' ? 'selected' : '' }}>Bakar</option>
                                </select>
                                @error('method')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="difficulty">Tingkat Kesulitan <span class="text-danger">*</span></label>
                                <select class="form-control @error('difficulty') is-invalid @enderror" id="difficulty" name="difficulty" required>
                                    <option value="mudah" {{ old('difficulty', $recipe->difficulty) == 'mudah' ? 'selected' : '' }}>Mudah</option>
                                    <option value="sedang" {{ old('difficulty', $recipe->difficulty) == 'sedang' ? 'selected' : '' }}>Sedang</option>
                                    <option value="sulit" {{ old('difficulty', $recipe->difficulty) == 'sulit' ? 'selected' : '' }}>Sulit</option>
                                </select>
                                @error('difficulty')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="prep_time">Waktu Pembuatan <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('prep_time') is-invalid @enderror" 
                                       id="prep_time" name="prep_time" value="{{ old('prep_time', $recipe->prep_time) }}" 
                                       placeholder="Contoh: 30 menit" required>
                                @error('prep_time')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="video_url">URL Video YouTube</label>
                                <input type="url" class="form-control" id="video_url" name="video_url" 
                                       value="{{ old('video_url', $recipe->video_url) }}" placeholder="https://www.youtube.com/embed/...">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Ingredients Section -->
            <div class="form-group">
                <label>Bahan-Bahan <span class="text-danger">*</span></label>
                <div id="ingredientsContainer">
                    @foreach($recipe->ingredients as $index => $ingredient)
                    <div class="ingredient-row row">
                        <div class="col-md-6">
                            <select class="form-control ingredient-select" name="ingredients[{{ $index }}][id]" required>
                                <option value="">Pilih Bahan</option>
                                @foreach($ingredients as $ing)
                                    <option value="{{ $ing->id }}" {{ $ing->id == $ingredient->id ? 'selected' : '' }}>
                                        {{ $ing->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-5">
                            <input type="text" class="form-control" name="ingredients[{{ $index }}][quantity]" 
                                   value="{{ $ingredient->pivot->quantity }}" 
                                   placeholder="Takaran (contoh: 500g, 2 siung)">
                        </div>
                        <div class="col-md-1">
                            <button type="button" class="btn btn-danger btn-sm remove-ingredient" 
                                    {{ $loop->first && $recipe->ingredients->count() == 1 ? 'style=display:none;' : '' }}>
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>
                    @endforeach
                </div>
                <button type="button" class="btn btn-sm btn-success mt-2" id="addIngredient">
                    <i class="fas fa-plus"></i> Tambah Bahan
                </button>
            </div>

            <!-- Steps Section -->
            <div class="form-group">
                <label>Langkah Memasak <span class="text-danger">*</span></label>
                <div id="stepsContainer">
                    @foreach($recipe->steps as $index => $step)
                    <div class="step-row">
                        <div class="d-flex">
                            <textarea class="form-control" name="steps[]" rows="2" required>{{ $step->instruction }}</textarea>
                            @if(!$loop->first)
                            <button type="button" class="btn btn-danger btn-sm ml-2 remove-step">
                                <i class="fas fa-times"></i>
                            </button>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
                <button type="button" class="btn btn-sm btn-success mt-2" id="addStep">
                    <i class="fas fa-plus"></i> Tambah Langkah
                </button>
            </div>

            <div class="form-group">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Update Resep
                </button>
                <a href="{{ route('admin.recipes.index') }}" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Batal
                </a>
            </div>
        </form>
    </div>
    <!-- /.card-body -->
</div>
@endsection

@section('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    $(document).ready(function() {
        // Initialize Select2 for ingredients
        $('.ingredient-select').select2({
            placeholder: 'Pilih Bahan',
            allowClear: true
        });

        let ingredientIndex = {{ $recipe->ingredients->count() }};
        let stepIndex = {{ $recipe->steps->count() }};

        // Add ingredient row
        $('#addIngredient').click(function() {
            const html = `
                <div class="ingredient-row row">
                    <div class="col-md-6">
                        <select class="form-control ingredient-select" name="ingredients[${ingredientIndex}][id]" required>
                            <option value="">Pilih Bahan</option>
                            @foreach($ingredients as $ingredient)
                                <option value="{{ $ingredient->id }}">{{ $ingredient->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-5">
                        <input type="text" class="form-control" name="ingredients[${ingredientIndex}][quantity]" 
                               placeholder="Takaran (contoh: 500g, 2 siung)">
                    </div>
                    <div class="col-md-1">
                        <button type="button" class="btn btn-danger btn-sm remove-ingredient">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
            `;
            $('#ingredientsContainer').append(html);
            $('#ingredientsContainer .ingredient-select').last().select2({
                placeholder: 'Pilih Bahan',
                allowClear: true
            });
            ingredientIndex++;
            updateRemoveButtons();
        });

        // Remove ingredient row
        $(document).on('click', '.remove-ingredient', function() {
            $(this).closest('.ingredient-row').remove();
            updateRemoveButtons();
        });

        // Add step row
        $('#addStep').click(function() {
            stepIndex++;
            const html = `
                <div class="step-row">
                    <div class="d-flex">
                        <textarea class="form-control" name="steps[]" rows="2" 
                                  placeholder="Langkah ${stepIndex}..." required></textarea>
                        <button type="button" class="btn btn-danger btn-sm ml-2 remove-step">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
            `;
            $('#stepsContainer').append(html);
        });

        // Remove step row
        $(document).on('click', '.remove-step', function() {
            $(this).closest('.step-row').remove();
        });

        function updateRemoveButtons() {
            $('.remove-ingredient').show();
            if ($('.ingredient-row').length === 1) {
                $('.remove-ingredient').first().hide();
            }
        }

        updateRemoveButtons();
    });

    function previewImage(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('imagePreview').src = e.target.result;
                document.getElementById('imagePreview').style.display = 'block';
                if (document.getElementById('currentImage')) {
                    document.getElementById('currentImage').style.display = 'none';
                }
            };
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endsection

