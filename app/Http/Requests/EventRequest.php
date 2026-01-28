<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EventRequest extends FormRequest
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
            'bannier'=> ['nullable', 'image', 'mimes:png,jpg,jpeg,gif', 'max:2048'], 
            'title'=> ['required', 'min:3'], 
            'resume'=> ['required', 'min:3'], 
            'location' => ['required', 'min:3'], 
            'event_date'=>['date', 'required'], 
            'status'=>['required', 'in:pending,published,finished'],
        ];
    }
}
