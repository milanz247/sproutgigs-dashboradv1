<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreDynamicEndpointRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return ['name' => ['required', 'string', 'max:255'], 'steps' => ['required', 'array', 'min:1'], 'steps.*' => ['required', 'string', 'max:2048'], 'pool_items' => ['sometimes', 'array'], 'pool_items.*' => ['string', 'max:2048'], 'pcode_secret' => ['nullable', 'string', 'max:255']];
    }
}
