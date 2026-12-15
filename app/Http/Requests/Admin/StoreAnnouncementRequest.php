<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreAnnouncementRequest extends FormRequest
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
            'submission_token' => ['required', 'uuid'],

            'title' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:500'],

            'type' => [
                'required',
                'in:info,success,warning,critical',
            ],

            'priority' => [
                'required',
                'integer',
                'min:0',
                'max:100',
            ],

            'target_audience' => [
                'required',
                'in:all,personal,business',
            ],

            'target_country' => [
                'nullable',
                'string',
                'size:2',
                'regex:/^[A-Z]{2}$/',
            ],

            'starts_at' => ['nullable', 'date'],

            'ends_at' => [
                'nullable',
                'date',
                'after:starts_at',
            ],

            'is_dismissible' => ['sometimes', 'boolean'],

            'action_label' => [
                'nullable',
                'required_with:action_url',
                'string',
                'max:100',
            ],

            'action_url' => [
                'nullable',
                'required_with:action_label',
                'url',
                'max:2048',
                'regex:/^https:\/\//i',
            ],

            'status' => [
                'required',
                'in:draft,published',
            ],
        ];
    }
}
