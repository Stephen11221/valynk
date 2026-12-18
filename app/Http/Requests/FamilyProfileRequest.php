<?php

namespace App\Http\Requests;

use App\Models\SitePage;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class FamilyProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('use-family-workspace');
    }

    /** @return array<string, array<mixed>> */
    public function rules(): array
    {
        $curricula = config('development.curricula');
        $grades = is_string($this->input('curriculum')) ? ($curricula[$this->input('curriculum')] ?? []) : [];

        return [
            'name' => ['required', 'string', 'max:120'],
            'birth_date' => ['required', 'date_format:Y-m-d', 'before_or_equal:'.today()->subYears(5)->toDateString(), 'after:'.today()->subYears(19)->toDateString()],
            'country' => ['required', 'string', 'max:100'],
            'relationship' => ['required', Rule::in(['Parent', 'Legal guardian', 'Other authorised caregiver'])],
            'education' => ['required', Rule::in(['In formal education', 'Home education', 'Alternative education', 'Not currently enrolled'])],
            'curriculum' => ['required', Rule::in(array_keys($curricula))],
            'grade' => ['required', 'string', Rule::in($grades)],
            'school' => ['nullable', 'string', 'max:150'],
            'language' => ['required', 'string', 'max:80'],
            'support_notes' => ['nullable', 'string', 'max:500'],
            'solution' => $this->isMethod('patch') ? ['prohibited'] : ['required', 'string', Rule::in(array_keys(SitePage::familyPrograms()))],
            'guardian' => ['accepted'],
        ];
    }
}
