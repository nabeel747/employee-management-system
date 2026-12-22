<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDepartmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $departmentId = $this->route('id');

        return [
            'name' => 'required|string|max:255|unique:departments,name,' . $departmentId,
            'description' => 'nullable|string',
            'status' => 'required|in:active,inactive',
        ];
    }
}