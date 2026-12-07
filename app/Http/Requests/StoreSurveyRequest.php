<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSurveyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $clean = function (mixed $value): ?string {
            if ($value === null) {
                return null;
            }

            $withoutScripts = preg_replace('/<(script|style)\b[^>]*>.*?<\/\1>/is', '', (string) $value) ?? (string) $value;
            $sanitized = trim(strip_tags($withoutScripts));

            return $sanitized === '' ? null : $sanitized;
        };

        $this->merge([
            'respondent_role' => $clean($this->input('respondent_role')),
            'suggestion' => $clean($this->input('suggestion')),
        ]);
    }

    public function rules(): array
    {
        return [
            'website_url' => ['nullable', 'string', 'max:0'],
            'respondent_role' => ['required', 'string', 'in:wali_murid,siswa,alumni,umum'],
            'rating_teaching' => ['required', 'integer', 'between:1,5'],
            'rating_facility' => ['required', 'integer', 'between:1,5'],
            'rating_service' => ['required', 'integer', 'between:1,5'],
            'suggestion' => ['nullable', 'string', 'max:1500'],
        ];
    }

    public function attributes(): array
    {
        return [
            'respondent_role' => __('survey_field_role'),
            'rating_teaching' => __('survey_field_teaching'),
            'rating_facility' => __('survey_field_facility'),
            'rating_service' => __('survey_field_service'),
            'suggestion' => __('survey_field_suggestion'),
        ];
    }
}
