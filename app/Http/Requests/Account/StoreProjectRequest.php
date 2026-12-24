<?php

namespace App\Http\Requests\Account;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreProjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null && $this->user()->isDesigner();
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'min:3', 'max:180'],
            'description' => ['nullable', 'string', 'max:10000'],
            'room_type_id' => ['nullable', 'integer', 'exists:room_types,id'],
            'style_id' => ['nullable', 'integer', 'exists:styles,id'],
            'city_id' => ['nullable', 'integer', 'exists:cities,id'],
            'area_m2' => ['nullable', 'numeric', 'min:1', 'max:100000'],
            'duration_weeks' => ['nullable', 'integer', 'min:1', 'max:520'],
            'budget_min' => ['nullable', 'integer', 'min:0', 'max:10000000000'],
            'budget_max' => ['nullable', 'integer', 'min:0', 'max:10000000000'],
            'tags' => ['nullable', 'array', 'max:10'],
            'tags.*' => ['integer', 'exists:tags,id'],
            'images' => ['nullable', 'array', 'max:30'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:8192'],
            'submit_for_moderation' => ['nullable', 'boolean'],
        ];
    }

    /**
     * @return array<int, callable(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                $min = $this->input('budget_min');
                $max = $this->input('budget_max');

                if (is_numeric($min) && is_numeric($max) && (int) $max < (int) $min) {
                    $validator->errors()->add('budget_max', 'Максимальный бюджет не может быть меньше минимального.');
                }
            },
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Укажите название кейса.',
            'title.min' => 'Название должно содержать минимум 3 символа.',
            'tags.max' => 'Можно выбрать не более 10 тегов.',
            'images.max' => 'В одном кейсе может быть не более 30 изображений.',
            'images.*.image' => 'Все загружаемые файлы должны быть изображениями.',
            'images.*.mimes' => 'Допустимые форматы: JPG, PNG, WebP.',
            'images.*.max' => 'Размер каждого изображения не должен превышать 8 МБ.',
        ];
    }
}
