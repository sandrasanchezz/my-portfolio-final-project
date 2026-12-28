<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('owner') ?? false;
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:100',
            'description' => 'required|string|max:700',
            'category' => 'required|string|max:45',
            'project_url' => 'nullable|url:http,https|max:2048',
            'image' => ['nullable', 'string', 'max:150', 'regex:/^[A-Za-z0-9_-]+\.(png|jpe?g|webp)$/iD'],
        ];
    }

    public function messages(): array
    {
        return [
            'project_url.url' => 'Use a full link starting with https:// or http://.',
            'image.regex' => 'Use a JPG, PNG or WebP filename with letters, numbers, hyphens or underscores.',
        ];
    }
}
