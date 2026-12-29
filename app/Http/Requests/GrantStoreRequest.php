<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GrantStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() || $this->user()?->isEditor();
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'category_id' => ['required', 'integer', Rule::exists('grant_categories', 'id')],
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', 'unique:grants,slug'],
            'type' => ['required', Rule::in(['penelitian', 'pengabdian'])],
            'year' => ['required', 'integer', 'digits:4', 'min:2000', 'max:2100'],
            'quota' => ['nullable', 'integer', 'min:0', 'max:10000'],
            'status' => ['required', Rule::in(['dibuka', 'segera_ditutup', 'ditutup'])],
            'summary' => ['nullable', 'string', 'max:2000'],
            'thumbnail_url' => ['nullable', 'string', 'max:2048'],
            'published_at' => ['nullable', 'date'],
        ];
    }
}
