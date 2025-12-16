<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProjectRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'user_id'       =>'required|exists:users,id',
            'status_id'     =>'required|exists:statuses,id',
            'category_id'   =>'required|exists:categories,id',
            'title'         =>'required|string|max:255',
            'description'   =>'required|string',
            'github_link'   =>'nullable|url',
            'image'         =>'required|image|max:2048',
            'tags'          =>'nullable|array',
            'stack'         =>'nullable|array',
            'demo_url'      =>'nullable|url',
        ];
    }
}
