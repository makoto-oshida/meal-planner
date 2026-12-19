<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FamilyMember extends Model
{
    // 大人子供の区分
    public const AGE_GROUP = ['adult', 'child'];

    // アレルギーの選択肢
    public const ALLERGIES = [
        'egg' => '卵',
        'milk' => '乳',
        'wheat' => '小麦',
        'buckwheat' => 'そば',
        'peanut' => '落花生',
        'shrimp' => 'えび',
        'crab' => 'かに',
        'walnut' => 'くるみ',
        'cashew' => 'カシューナッツ',
    ];

    // 食事量の選択肢
    public const PORTION_SIZES = ['0.3', '0.5', '0.7', '1.0', '1.5'];

    protected $fillable = [
        'user_id',
        'name',
        'age_group',
        'allergies',
        'allergy_other',
        'not_like_foods',
        'portion_size',
    ];

    // allergiesが一つでも登録されているか
    public function hasAllergies(): bool
    {
        return ! empty($this->allergies) || ! empty($this->allergy_other);
    }

    // allergy_otherが登録されているか
    public function hasAllergyOther(): bool
    {
        return ! empty($this->allergy_other);
    }

    // 嫌いな食べ物が登録されているか
    public function hasNotLikeFoods(): bool
    {
        return ! empty($this->not_like_foods);
    }

    protected function casts(): array
    {
        return [
            'allergies' => 'array',
            'portion_size' => 'decimal:1',
        ];
    }
}
