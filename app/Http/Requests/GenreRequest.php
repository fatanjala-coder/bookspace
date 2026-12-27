<?php

namespace App\Http\Requests;

use App\Models\Genre;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class GenreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('manage-genres') ?? false;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $name = Genre::normalizeName((string) $this->input('name'));
            $slug = Genre::slugFor($name);

            if ($slug === '') {
                $validator->errors()->add('name', 'Nama genre tidak valid.');

                return;
            }

            $genre = $this->route('genre');
            $exists = Genre::where('slug', $slug)
                ->when($genre instanceof Genre, fn ($query) => $query->whereKeyNot($genre->id))
                ->exists();

            if ($exists) {
                $validator->errors()->add('name', 'Genre dengan nama ini sudah ada.');
            }
        });
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama genre wajib diisi.',
        ];
    }
}
