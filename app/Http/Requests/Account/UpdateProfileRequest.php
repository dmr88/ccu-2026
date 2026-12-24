<?php

namespace App\Http\Requests\Account;

use App\Enums\ProjectStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProfileRequest extends FormRequest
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
        $user = $this->user();

        $rules = [
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'city_id' => ['nullable', 'integer', 'exists:cities,id'],
            'phone' => ['nullable', 'string', 'max:32'],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:8192'],
            'remove_avatar' => ['nullable', 'boolean'],
        ];

        if ($user && $user->isDesigner()) {
            $rules['bio'] = ['nullable', 'string', 'max:3000'];
            $rules['experience_years'] = ['nullable', 'integer', 'min:0', 'max:60'];
            $rules['instagram'] = ['nullable', 'string', 'max:120'];
            $rules['services'] = ['nullable', 'array', 'max:20'];
            $rules['services.*.name'] = ['nullable', 'string', 'max:120'];
            $rules['services.*.price_from'] = ['nullable', 'integer', 'min:0', 'max:100000000'];
            $rules['pinned_project_id'] = [
                'nullable',
                'integer',
                Rule::exists('projects', 'id')
                    ->where('designer_id', $user->id)
                    ->where('status', ProjectStatus::Approved->value),
            ];
        }

        return $rules;
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Укажите имя.',
            'avatar.image' => 'Аватар должен быть изображением.',
            'avatar.mimes' => 'Допустимые форматы аватара: JPG, PNG, WebP.',
            'avatar.max' => 'Размер аватара не должен превышать 8 МБ.',
            'pinned_project_id.exists' => 'Закрепить можно только свой опубликованный кейс.',
        ];
    }
}
