<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfileUpdateRequest extends FormRequest
{
    // public function rules(): array
    // {
    //     return [
    //         'name' => ['required', 'string', 'max:255'],
    //         'email' => [
    //             'required',
    //             'string',
    //             'lowercase',
    //             'email',
    //             'max:255',
    //             Rule::unique(User::class)->ignore($this->user()->id),
    //         ],
    //         'phone' => [
    //             'nullable',
    //             'string',
    //             'max:20',
    //             Rule::unique(User::class)->ignore($this->user()->id),
    //         ],
    //         'avatar' => [
    //             'nullable',
    //             'image',
    //             'mimes:jpeg,png,jpg,gif,svg,webp',
    //             'max:2048',
    //         ],
    //     ];
    // }

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email'],
            'phone' => ['nullable', 'string'],
            'avatar' => ['nullable', 'image', 'max:2048'],
        ];
    }

}
