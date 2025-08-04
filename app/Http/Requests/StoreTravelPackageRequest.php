<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTravelPackageRequest extends FormRequest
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
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'destination' => 'required|string|max:255',
            'duration_days' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0',
            'max_capacity' => 'required|integer|min:1',
            'available_spots' => 'required|integer|min:0|lte:max_capacity',
            'start_date' => 'required|date|after:today',
            'end_date' => 'required|date|after:start_date',
            'inclusions' => 'nullable|array',
            'inclusions.*' => 'string',
            'exclusions' => 'nullable|array',
            'exclusions.*' => 'string',
            'status' => 'in:active,inactive,full,cancelled',
        ];
    }

    /**
     * Get custom error messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Package name is required.',
            'description.required' => 'Package description is required.',
            'destination.required' => 'Destination is required.',
            'duration_days.required' => 'Duration is required.',
            'duration_days.min' => 'Duration must be at least 1 day.',
            'price.required' => 'Price is required.',
            'price.min' => 'Price must be a positive number.',
            'max_capacity.required' => 'Maximum capacity is required.',
            'max_capacity.min' => 'Maximum capacity must be at least 1.',
            'available_spots.lte' => 'Available spots cannot exceed maximum capacity.',
            'start_date.after' => 'Start date must be in the future.',
            'end_date.after' => 'End date must be after start date.',
        ];
    }
}