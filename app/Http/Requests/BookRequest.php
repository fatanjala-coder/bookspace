<?php

namespace App\Http\Requests;

use App\Models\Book;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BookRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'author' => ['required', 'string', 'max:255'],
            'publisher' => ['required', 'string', 'max:255'],
            'publication_year' => ['required', 'integer', 'min:1000', 'max:'.(date('Y') + 1)],
            'isbn' => ['nullable', 'string', 'max:20', 'regex:/^[0-9Xx\-\s]+$/'],
            'genres' => ['required_without:category', 'array', 'min:1', 'max:8'],
            'genres.*' => ['required', 'string', 'max:100'],
            'category' => ['required_without:genres', 'nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:5000'],
            'cover' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'reading_status' => ['required', Rule::in(array_keys(Book::STATUSES))],
            'visibility' => ['sometimes', Rule::in(array_keys(Book::VISIBILITIES))],
            'remove_cover' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Judul buku wajib diisi.',
            'author.required' => 'Nama penulis wajib diisi.',
            'publisher.required' => 'Nama penerbit wajib diisi.',
            'publication_year.required' => 'Tahun terbit wajib diisi.',
            'publication_year.integer' => 'Tahun terbit harus berupa angka.',
            'publication_year.min' => 'Tahun terbit minimal 1000.',
            'publication_year.max' => 'Tahun terbit tidak boleh melebihi tahun depan.',
            'isbn.regex' => 'Format ISBN hanya boleh berisi angka, tanda hubung, atau huruf X.',
            'genres.required_without' => 'Pilih minimal satu genre.',
            'genres.array' => 'Genre harus berupa pilihan jamak.',
            'genres.min' => 'Pilih minimal satu genre.',
            'genres.max' => 'Maksimal 8 genre per buku.',
            'genres.*.max' => 'Nama genre maksimal 100 karakter.',
            'category.required_without' => 'Kategori wajib diisi.',
            'cover.image' => 'File cover harus berupa gambar.',
            'cover.mimes' => 'Format cover harus JPG, PNG, atau WebP.',
            'cover.max' => 'Ukuran cover maksimal 2 MB.',
        ];
    }
}
