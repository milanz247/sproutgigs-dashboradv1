<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreSproutGigsCredentialRequest extends FormRequest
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
        return ['sg_user_id' => ['required', 'string', 'max:255'], 'sg_api_secret' => ['required', 'string', 'max:2048'], 'telegram_bot_token' => ['nullable', 'string', 'max:2048'], 'telegram_chat_id' => ['nullable', 'string', 'max:255']];
    }
}
