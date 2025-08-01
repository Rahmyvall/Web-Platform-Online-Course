<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCourseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() && $this->user()->hasAnyRole(['owner', 'teacher']);
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'path_trailer' => 'nullable|string|max:255',
            'about' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'course_keypoints' => 'nullable|array',
            'course_keypoints.*' => 'string'
        ];
    }
}