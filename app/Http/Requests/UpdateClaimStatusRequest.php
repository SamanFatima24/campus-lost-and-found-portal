<?php

namespace App\Http\Requests;

use App\Services\ClaimStatusWorkflow;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateClaimStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'status' => [
                'required',
                'string',
                Rule::in([
                    ClaimStatusWorkflow::PENDING,
                    ClaimStatusWorkflow::UNDER_REVIEW,
                ]),
            ],
            'reviewer_note' => [
                'nullable',
                'string',
                'max:3000',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'status.required' => 'A claim status is required.',
            'status.in' => 'The selected claim status is invalid.',
            'reviewer_note.max' => 'The reviewer note must not exceed 3000 characters.',
        ];
    }
}
