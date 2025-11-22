<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreReviewRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // أي مستخدم مسجّل يمكنه إضافة تقييم
    }

    public function rules(): array
    {
        return [
            'rating' => 'required|integer|min:1|max:5',
            'review_text' => 'nullable|string|max:1000',
        ];
    }

    public function messages(): array
    {
        return [
            'rating.required' => 'التقييم مطلوب.',
            'rating.min' => 'التقييم يجب أن يكون بين 1 و 5.',
            'rating.max' => 'التقييم يجب أن يكون بين 1 و 5.',
            'review_text.max' => 'التعليق لا يمكن أن يتجاوز 1000 حرف.',
        ];
    }
}