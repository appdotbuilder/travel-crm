<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBookingRequest extends FormRequest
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
            'client_id' => 'required|exists:clients,id',
            'travel_package_id' => 'required|exists:travel_packages,id',
            'booking_date' => 'required|date',
            'number_of_travelers' => 'required|integer|min:1',
            'total_amount' => 'required|numeric|min:0',
            'amount_paid' => 'nullable|numeric|min:0|lte:total_amount',
            'payment_status' => 'in:pending,partial,paid,refunded',
            'booking_status' => 'in:confirmed,pending,cancelled,completed',
            'special_requirements' => 'nullable|string',
            'notes' => 'nullable|string',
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
            'client_id.required' => 'Please select a client.',
            'client_id.exists' => 'Selected client does not exist.',
            'travel_package_id.required' => 'Please select a travel package.',
            'travel_package_id.exists' => 'Selected travel package does not exist.',
            'booking_date.required' => 'Booking date is required.',
            'number_of_travelers.required' => 'Number of travelers is required.',
            'number_of_travelers.min' => 'At least 1 traveler is required.',
            'total_amount.required' => 'Total amount is required.',
            'total_amount.min' => 'Total amount must be a positive number.',
            'amount_paid.lte' => 'Amount paid cannot exceed total amount.',
        ];
    }
}