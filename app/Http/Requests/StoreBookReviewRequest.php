<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class StoreBookReviewRequest extends BookReviewRequest
{
    public function rules(): array
    {
        return array_merge(parent::rules(), [
            'rating' => [
                'required', 'integer', 'between:1,5',
                Rule::unique('book_reviews', 'user_id')
                    ->where('book_id', $this->route('book')->id)
                    ->where('user_id', $this->user()->id),
            ],
        ]);
    }

    public function messages(): array
    {
        return array_merge(parent::messages(), [
            'rating.unique' => 'Anda sudah memberikan ulasan untuk buku ini. Silakan edit ulasan Anda.',
        ]);
    }
}
