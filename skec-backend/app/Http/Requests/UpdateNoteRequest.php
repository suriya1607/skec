<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateNoteRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'title'          => ['sometimes', 'string', 'max:255'],
            'description'    => ['nullable', 'string'],
            'category_id'    => ['nullable', 'string'],
            'category_ids'   => ['nullable', 'array'],
            'category_ids.*' => ['exists:note_categories,id'],
            'subject_id'     => ['nullable', 'exists:note_subjects,id'],
            'status'         => ['sometimes', 'in:published,draft'],
            'allow_download' => ['sometimes', 'boolean'],
        ];
    }
}
