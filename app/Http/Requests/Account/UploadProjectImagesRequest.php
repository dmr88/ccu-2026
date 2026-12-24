<?php

namespace App\Http\Requests\Account;

use Illuminate\Foundation\Http\FormRequest;

class UploadProjectImagesRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'images' => ['required', 'array', 'min:1', 'max:30'],
            'images.*' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:8192'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'images.required' => 'Выберите хотя бы одно изображение.',
            'images.*.image' => 'Файл должен быть изображением.',
            'images.*.mimes' => 'Допустимые форматы: JPG, PNG, WebP.',
            'images.*.max' => 'Размер каждого изображения не должен превышать 8 МБ.',
        ];
    }
}
