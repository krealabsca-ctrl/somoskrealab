<?php

namespace App\Http\Requests;

use App\Support\Clean;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PostRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    protected function prepareForValidation(): void
    {
        $tags = collect(explode(',', (string) $this->input('tags')))
            ->map(fn ($t) => Clean::line($t, 40))->filter()->unique()->take(10)->implode(', ');

        $this->merge([
            'title' => Clean::line($this->input('title'), 160),
            'slug' => Str::slug(Clean::line($this->input('slug'), 180)) ?: null,
            'excerpt' => Clean::text($this->input('excerpt'), 300) ?: null,
            'body' => Clean::text($this->input('body'), 100000),
            'cover_alt' => Clean::line($this->input('cover_alt'), 160) ?: null,
            'meta_title' => Clean::line($this->input('meta_title'), 70) ?: null,
            'meta_description' => Clean::line($this->input('meta_description'), 170) ?: null,
            'focus_keyword' => Clean::line($this->input('focus_keyword'), 80) ?: null,
            'tags' => $tags ?: null,
            'published_at' => $this->filled('published_at') ? $this->input('published_at') : null,
            'is_published' => $this->boolean('is_published'),
            'remove_cover' => $this->boolean('remove_cover'),
        ]);
    }

    public function rules(): array
    {
        $img = config('krealab.images');
        $post = $this->route('post');

        return [
            'title' => ['required', 'string', 'min:5', 'max:160'],
            'slug' => ['nullable', 'string', 'max:180', 'alpha_dash', Rule::unique('posts', 'slug')->ignore($post?->id)],
            'category' => ['required', Rule::in(array_keys(config('krealab.blog_categories')))],
            'excerpt' => ['nullable', 'string', 'max:300'],
            'body' => ['required', 'string', 'min:50'],
            'cover' => [
                'nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp',
                'mimetypes:image/jpeg,image/png,image/webp',
                'max:'.$img['max_kb'],
            ],
            'cover_alt' => ['nullable', 'string', 'max:160'],
            'meta_title' => ['nullable', 'string', 'max:70'],
            'meta_description' => ['nullable', 'string', 'max:170'],
            'focus_keyword' => ['nullable', 'string', 'max:80'],
            'tags' => ['nullable', 'string', 'max:255'],
            'published_at' => ['nullable', 'date'],
            'is_published' => ['boolean'],
            'remove_cover' => ['boolean'],
        ];
    }

    public function attributes(): array
    {
        return [
            'title' => 'título', 'body' => 'contenido', 'category' => 'categoría',
            'excerpt' => 'resumen', 'cover' => 'imagen de portada', 'slug' => 'URL',
        ];
    }
}
