<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class PostSproutGigsJobRequest extends FormRequest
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
        return [
            'test' => ['sometimes', 'integer', 'in:0,1'], 'zone_id' => ['required_without:list_id', 'prohibited_with:list_id', 'string'],
            'list_id' => ['required_without:zone_id', 'prohibited_with:zone_id', 'integer'], 'category_id' => ['required', 'string'],
            'title' => ['required', 'string', 'max:255'], 'instructions' => ['required_without:dynamic_endpoint', 'prohibited_with:dynamic_endpoint', 'array'],
            'instructions.*' => ['string'], 'dynamic_endpoint' => ['required_without:instructions', 'prohibited_with:instructions', 'url:https', 'max:2048'],
            'proofs' => ['required', 'array', 'max:4'], 'proofs.*.type' => ['required', 'in:date,datetime,email,list,number,screenshot,text,url'],
            'proofs.*.description' => ['required', 'string'], 'num_tasks' => ['required', 'integer', 'min:1', 'max:9999'],
            'task_value' => ['required', 'numeric', 'min:0.001'], 'autorate' => ['sometimes', 'in:NO,V,V+R'], 'challenges' => ['sometimes', 'array', 'max:3'],
            'speed' => ['sometimes', 'integer', 'between:1,1000'], 'ttr' => ['sometimes', 'integer', 'between:1,90'], 'distribution' => ['sometimes', 'integer', 'between:25,100'],
        ];
    }

    /** @return array<callable(Validator): void> */
    public function after(): array
    {
        return [function (Validator $validator): void {
            $categoryId = $this->string('category_id')->toString();
            $autorate = $this->string('autorate', 'NO')->toString();

            if ($this->filled('challenges') && in_array($autorate, ['V', 'V+R'], true)) {
                $validator->errors()->add('challenges', 'Challenges cannot be combined with System Verify autorating.');
            }

            if ($categoryId === '9801' && $this->integer('num_tasks') > 1000) {
                $validator->errors()->add('num_tasks', 'Qualification jobs are limited to 1000 tasks.');
            }

            if (str_starts_with($categoryId, '10') && in_array($this->string('zone_id')->toString(), ['west1', 'europe1', 'europe2'], true)) {
                $validator->errors()->add('zone_id', 'SEO jobs cannot target Western or European zones.');
            }
        }];
    }
}
