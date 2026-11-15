<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class RateSproutGigsTasksRequest extends FormRequest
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
        return ['job_id' => ['required', 'string'], 'tasks' => ['required', 'array', 'max:1000'], 'tasks.*.id' => ['required', 'string'], 'tasks.*.rating' => ['required', 'in:ok,not_ok,revise'], 'tasks.*.comment' => ['required_if:tasks.*.rating,not_ok,revise', 'nullable', 'string', 'max:1024'], 'tasks.*.bonus' => ['nullable', 'numeric', 'min:0'], 'tasks.*.block_worker' => ['sometimes', 'boolean'], 'tasks.*.remove_from_list' => ['sometimes', 'boolean']];
    }
}
