<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProjectRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'user_id'       =>'sometimes|exists:users,id',
            'status_id'     =>'sometimes|exists:statuses,id',
            'category_id'   =>'sometimes|exists:categories,id',
            'title'         =>'sometimes|string|max:255',
            'description'   =>'sometimes|string',
            'github_link'   =>'nullable|url',
            'image'         =>'nullable|image|max:2048',
            'tags'          =>'nullable|array',
            'stack'         =>'nullable|array',
            'demo_url'      =>'nullable|url',
        ];
    }
}
