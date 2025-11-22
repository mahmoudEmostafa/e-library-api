<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBookRequest extends FormRequest
{
    public function authorize(): bool
    {
        // فقط المستخدمون من نوع "admin" يمكنهم إضافة كتب
        return $this->user()->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'description' => 'nullable|string',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // 2MB
            'pdf_path' => 'required|file|mimes:pdf|max:10240', // 10MB
            'category_id' => 'required|exists:categories,id',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'العنوان مطلوب.',
            'author.required' => 'اسم المؤلف مطلوب.',
            'pdf_path.required' => 'ملف PDF مطلوب.',
            'category_id.required' => 'يجب اختيار تصنيف.',
            'category_id.exists' => 'التصنيف المختار غير موجود.',
        ];
    }
}