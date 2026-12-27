<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->is_owner;
    }

    /**
     * @return array<string, list<string>>
     */
    /**
 * @return array<string, mixed>
 */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:100'],
            'description' => ['required', 'string', 'max:1000'],
            'category' => ['nullable', 'string', 'max:50'],
            'project_url' => ['nullable', 'url:http,https', 'max:255'],
        ];
    }
}
