<?php

namespace App\Http\Requests;

use App\Support\Clean;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'title' => Clean::line($this->input('title'), 120),
            'client' => Clean::line($this->input('client'), 120) ?: null,
            'description' => Clean::text($this->input('description'), 600) ?: null,
            'link' => Clean::line($this->input('link'), 255) ?: null,
            'year' => $this->filled('year') ? $this->input('year') : null,
            'is_published' => $this->boolean('is_published'),
            'is_featured' => $this->boolean('is_featured'),
            'remove_image' => $this->boolean('remove_image'),
        ]);
    }

    public function rules(): array
    {
        $img = config('krealab.images');

        return [
            'title' => ['required', 'string', 'min:2', 'max:120'],
            'client' => ['nullable', 'string', 'max:120'],
            'category' => ['required', Rule::in(array_keys(config('krealab.categories')))],
            'year' => ['nullable', 'integer', 'min:2000', 'max:'.(date('Y') + 1)],
            'description' => ['nullable', 'string', 'max:600'],
            // Solo enlaces http(s): nada de "javascript:" ni "data:".
            'link' => ['nullable', 'url:https,http', 'max:255'],
            'image' => [
                'nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp',
                'mimetypes:image/jpeg,image/png,image/webp',
                'max:'.$img['max_kb'],
            ],
            'is_published' => ['boolean'],
            'is_featured' => ['boolean'],
            'remove_image' => ['boolean'],
        ];
    }
}
