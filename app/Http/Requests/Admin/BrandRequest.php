<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class BrandRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'url' => 'required|string|max:255',
            'meta_title' => 'required|string|max:255',
            'meta_description' => 'required|string',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'Brand name is required.',
            'url.required' => 'Brand URL is required.',
            'meta_title.required' => 'Meta title is required.',
            'meta_description.required' => 'Meta description is required.',
        ];
    }
}
