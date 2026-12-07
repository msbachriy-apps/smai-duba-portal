<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAlumniTracerRequest extends FormRequest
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
            'full_name' => $clean($this->input('full_name')),
            'phone' => $clean($this->input('phone')),
            'email' => $clean($this->input('email')),
            'address' => $clean($this->input('address')),
            'current_status' => $clean($this->input('current_status')),
            'education_level' => $clean($this->input('education_level')),
            'education_institution' => $clean($this->input('education_institution')),
            'education_major' => $clean($this->input('education_major')),
            'institution_name' => $clean($this->input('institution_name')),
            'major_or_role' => $clean($this->input('major_or_role')),
            'testimonial' => $clean($this->input('testimonial')),
        ]);
    }

    public function rules(): array
    {
        $emailRule = app()->runningUnitTests() ? 'email:rfc' : 'email:rfc,dns';

        return [
            'website_url' => ['nullable', 'string', 'max:0'],
            'full_name' => ['required', 'string', 'min:3', 'max:120'],
            'graduation_year' => ['required', 'integer', 'min:2014', 'max:'.(int) date('Y')],
            'phone' => ['required', 'string', 'min:8', 'max:30', 'regex:/^[0-9+\-\s()]+$/'],
            'email' => ['nullable', 'string', 'max:120', $emailRule],
            'address' => ['required', 'string', 'min:5', 'max:255'],
            'current_status' => ['required', 'string', 'in:kuliah,kerja,wirausaha,pesantren,lainnya'],
            'education_level' => ['nullable', 'string', 'max:60'],
            'education_institution' => ['nullable', 'string', 'max:150'],
            'education_major' => ['nullable', 'string', 'max:150'],
            'institution_name' => ['nullable', 'string', 'max:150'],
            'major_or_role' => ['nullable', 'string', 'max:150'],
            'testimonial' => ['nullable', 'string', 'max:1000'],
            'photo' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    public function attributes(): array
    {
        return [
            'full_name' => __('alumni_field_name'),
            'graduation_year' => __('alumni_field_year'),
            'phone' => __('alumni_field_phone'),
            'email' => __('alumni_field_email'),
            'address' => __('alumni_field_address'),
            'current_status' => __('alumni_field_status'),
            'institution_name' => __('alumni_field_institution'),
            'major_or_role' => __('alumni_field_role'),
            'testimonial' => __('alumni_field_testimonial'),
            'photo' => __('alumni_field_photo'),
        ];
    }
}
