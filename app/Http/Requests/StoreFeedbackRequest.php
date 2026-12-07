<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreFeedbackRequest extends FormRequest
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
            'is_anonymous' => $this->boolean('is_anonymous'),
            'sender_name' => $clean($this->input('sender_name')),
            'sender_role' => $clean($this->input('sender_role')),
            'category' => $clean($this->input('category')),
            'message' => $clean($this->input('message')),
        ]);
    }

    public function rules(): array
    {
        return [
            'website_url' => ['nullable', 'string', 'max:0'],
            'is_anonymous' => ['nullable', 'boolean'],
            'sender_name' => ['nullable', 'string', 'max:100'],
            'sender_role' => ['required', 'string', 'in:wali_murid,siswa,alumni,umum'],
            'category' => ['required', 'string', 'in:akademik,fasilitas,pelayanan,kepesantrenan,lainnya'],
            'message' => ['required', 'string', 'min:10', 'max:2000'],
        ];
    }

    public function attributes(): array
    {
        return [
            'sender_name' => __('feedback_field_name'),
            'sender_role' => __('feedback_field_role'),
            'category' => __('feedback_field_category'),
            'message' => __('feedback_field_message'),
        ];
    }
}
