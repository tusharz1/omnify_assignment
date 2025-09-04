<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Carbon\Carbon;

class CreateEventRequest extends FormRequest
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
            'location' => 'required|string|max:255',
            'start_time' => 'required|date|after:now',
            'end_time' => 'required|date|after:start_time',
            'max_capacity' => 'required|integer|min:1|max:10000'
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Event name is required.',
            'name.max' => 'Event name cannot exceed 255 characters.',
            'location.required' => 'Event location is required.',
            'location.max' => 'Event location cannot exceed 255 characters.',
            'start_time.required' => 'Event start time is required.',
            'start_time.date' => 'Start time must be a valid date.',
            'start_time.after' => 'Start time must be in the future.',
            'end_time.required' => 'Event end time is required.',
            'end_time.date' => 'End time must be a valid date.',
            'end_time.after' => 'End time must be after start time.',
            'max_capacity.required' => 'Maximum capacity is required.',
            'max_capacity.integer' => 'Maximum capacity must be a number.',
            'max_capacity.min' => 'Maximum capacity must be at least 1.',
            'max_capacity.max' => 'Maximum capacity cannot exceed 10,000.'
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        // Convert timezone-aware timestamps to UTC for storage
        if ($this->has('start_time')) {
            $this->merge([
                'start_time' => Carbon::parse($this->start_time)->utc()
            ]);
        }

        if ($this->has('end_time')) {
            $this->merge([
                'end_time' => Carbon::parse($this->end_time)->utc()
            ]);
        }
    }
}
