<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateRecipeRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user() && $this->user()->isAdmin();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $recipeId = $this->route('recipe')->id ?? null;

        return [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'origin' => 'required|in:lokal,luar',
            'method' => 'required|in:goreng,rebus,panggang,bakar',
            'difficulty' => 'required|in:mudah,sedang,sulit',
            'prep_time' => 'required|string|max:255',
            'video_url' => 'nullable|url|max:500',
            'ingredients' => 'required|array|min:1',
            'ingredients.*.id' => 'required|exists:ingredients,id',
            'ingredients.*.quantity' => 'nullable|string|max:255',
            'steps' => 'required|array|min:1',
            'steps.*' => 'required|string',
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Judul resep wajib diisi.',
            'origin.required' => 'Asal makanan wajib dipilih.',
            'method.required' => 'Metode memasak wajib dipilih.',
            'difficulty.required' => 'Tingkat kesulitan wajib dipilih.',
            'prep_time.required' => 'Waktu pembuatan wajib diisi.',
            'ingredients.required' => 'Minimal harus ada 1 bahan.',
            'ingredients.min' => 'Minimal harus ada 1 bahan.',
            'steps.required' => 'Minimal harus ada 1 langkah memasak.',
            'steps.min' => 'Minimal harus ada 1 langkah memasak.',
            'image.image' => 'File harus berupa gambar.',
            'image.max' => 'Ukuran gambar maksimal 2MB.',
        ];
    }
}
