<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateEmployeeRequest extends FormRequest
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
     */
    public function rules(): array
    {
        $employeeId = $this->route('id');

        return [
            'employee_code' => 'required|string|max:255|unique:employees,employee_code,' . $employeeId,
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:employees,email,' . $employeeId,
            'phone' => 'nullable|string|max:255',
            'gender' => 'nullable|in:Male,Female,Other',
            'designation' => 'required|string|max:255',
            'department_id' => 'required|exists:departments,id',
            'profile_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'joining_date' => 'required|date',
            'status' => 'required|in:active,inactive',
        ];
    }
}
