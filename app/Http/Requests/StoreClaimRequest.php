<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreClaimRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'verification_answer' => [
                'bail',
                'required',
                'string',
                'min:2',
                'max:1000',
            ],

            'campus_id' => [
                'bail',
                'required',
                'string',
                'max:50',
            ],

            'lost_timeframe' => [
                'bail',
                'required',
                'string',
                'min:5',
                'max:255',
            ],

            'proof_description' => [
                'bail',
                'required',
                'string',
                'min:10',
                'max:3000',
            ],

            'proof_image' => [
                'bail',
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],

            'declaration_accepted' => [
                'bail',
                'required',
                'accepted',
            ],
        ];
    }

    /**
     * Custom validation messages.
     */
    public function messages(): array
    {
        return [
            'verification_answer.required' => 'Verification answer is required.',
            'verification_answer.min' => 'The verification answer must contain at least 2 characters.',
            'verification_answer.max' => 'The verification answer must not exceed 1000 characters.',
            'campus_id.required' => 'Student or staff ID is required.',
            'lost_timeframe.required' => 'Please provide the approximate lost date and time.',
            'lost_timeframe.min' => 'Provide a more specific approximate lost date and time.',
            'proof_description.required' => 'Please provide ownership proof details.',
            'proof_description.min' => 'Provide at least 10 characters describing the ownership evidence.',
            'proof_description.max' => 'The ownership proof description must not exceed 3000 characters.',
            'proof_image.uploaded' => 'The proof image could not be uploaded. Please try a smaller file.',
            'proof_image.image' => 'The uploaded file must be a valid image.',
            'proof_image.mimes' => 'Only JPG, JPEG, PNG, and WEBP images are allowed.',
            'proof_image.max' => 'The proof image must not exceed 5 MB.',
            'declaration_accepted.accepted' => 'You must accept the ownership declaration.',
        ];
    }
}
