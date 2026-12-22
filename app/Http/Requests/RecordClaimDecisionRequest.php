<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class RecordClaimDecisionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'decision' => [
                'required',
                'string',
                Rule::in(['approve', 'reject', 'more_info']),
            ],
            'reason' => [
                'nullable',
                'string',
                'max:1000',
            ],
            'reviewer_note' => [
                'nullable',
                'string',
                'max:3000',
            ],
            'checklist' => [
                'sometimes',
                'array',
            ],
            'checklist.verification_answer_match' => [
                'sometimes',
                'accepted',
            ],
            'checklist.physical_campus_id_verified' => [
                'sometimes',
                'accepted',
            ],
            'checklist.proof_correlated' => [
                'sometimes',
                'accepted',
            ],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            if ($this->input('decision') === 'approve') {
                foreach ([
                    'verification_answer_match',
                    'physical_campus_id_verified',
                    'proof_correlated',
                ] as $item) {
                    if (! $this->boolean("checklist.$item")) {
                        $validator->errors()->add(
                            "checklist.$item",
                            'This verification item must be confirmed before approval.'
                        );
                    }
                }
            }

            if (in_array($this->input('decision'), ['reject', 'more_info'], true)
                && blank($this->input('reviewer_note'))) {
                $validator->errors()->add(
                    'reviewer_note',
                    'A reviewer note is required for this decision.'
                );
            }
        });
    }

    public function messages(): array
    {
        return [
            'decision.required' => 'Choose an approval, rejection, or more-information action.',
            'decision.in' => 'The selected claim decision is invalid.',
            'reason.max' => 'The rejection reason must not exceed 1000 characters.',
            'reviewer_note.max' => 'The reviewer note must not exceed 3000 characters.',
        ];
    }
}
