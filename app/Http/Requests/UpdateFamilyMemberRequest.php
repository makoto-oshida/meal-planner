<?php

namespace App\Http\Requests;

use App\Models\FamilyMember;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateFamilyMemberRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    // アレルギーが未選択の場合、バリデーション前に空配列を使う
    protected function prepareForValidation(): void
    {
        $this->mergeIfMissing([
            'allergies' => [],
        ]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    // storeと兼用
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:50'],
            'age_group' => ['required', Rule::in(FamilyMember::AGE_GROUP)],
            'allergies' => ['nullable', 'array'],
            'allergies.*' => ['string', Rule::in(array_keys(FamilyMember::ALLERGIES))],
            'allergy_other' => ['nullable', 'string', 'max:300'],
            'not_like_foods' => ['nullable', 'string', 'max:300'],
            'portion_size' => ['required', Rule::in(FamilyMember::PORTION_SIZES)],
        ];
    }

    //　storeと兼用
    public function messages(): array
    {
        return [
            'allergies' => '選択内容を確認してください',
            'allergies.*.string' => '選択内容を確認してください',
        ];
    }
}
