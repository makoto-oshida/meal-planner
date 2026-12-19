<div class="hidden" data-step data-view="3">
    <h1 class="mt-6 w-full text-center text-2xl font-bold">登録の内容を確認しましょう。</h1>
    <p class=" w-full text-center text-gray-500">以下の内容で登録します。<br>よろしいですか？</p>
    @error('family_member')
        <p class="text-red-500 text-sm">
            {{ $message }}
        </p>
    @enderror
    {{-- 家族メンバーの確認項目：名前、大人子供の区分、食べる量、アレルギー、その他のアレルギー、嫌いな食べ物 --}}
    <ul>
        @forelse ($members as $member)
            <li>
                <div class="flex items-center gap-3 border rounded-sm py-2 mt-2">
                    <img src="{{ asset('images/adult.svg') }}" alt="adultIcon" class="w-8 h-8 ml-4">
                    <div>
                        {{-- 名前 --}}
                        <h3>{{ $member->name }}</h3>
                        {{-- 大人子供の区分：食べる量 --}}
                        <p class="text-gray-400 font-medium">
                            {{ match ($member->age_group) {
                                'adult' => '大人',
                                'child' => '子供',
                                default => '未設定',
                            } }}：<span
                                class="text-orange-400">
                                {{ match ($member->portion_size) {
                                    '1.5' => '多め',
                                    '1.0' => '普通',
                                    '0.7' => '少なめ',
                                    default => '未設定',
                                } }}</span>
                        </p>
                        {{-- アレルギー --}}
                        <p class="text-gray-400 font-medium">アレルギー：
                            @if ($member->hasAllergies())
                                {{-- tureの時の表示　--}}
                                @foreach ($member->allergies ?? [] as $allergy)
                                    <span
                                        class="text-orange-400">{{ \App\Models\FamilyMember::ALLERGIES[$allergy] }}</span>
                                @endforeach
                            @else
                                {{-- falseの時の表示 --}}
                                <span class="text-orange-400">なし</span>
                            @endif
                        </p>
                        {{-- その他のアレルギー --}}
                        <p class="text-gray-400 font-medium">その他のアレルギー：
                            @if ($member->hasAllergyOther())
                                <span class="text-orange-400">{{ $member->allergy_other }}</span>
                            @else
                                <span class="text-orange-400">なし</span>
                            @endif
                            {{-- 嫌いな食べ物 --}}
                        <p class="text-gray-400 font-medium">嫌いな食べ物：
                            @if ($member->hasNotLikeFoods())
                                <span class="text-orange-400">{{ $member->not_like_foods }}</span>
                            @else
                                <span class="text-orange-400">なし</span>
                            @endif
                        </p>
                    </div>
                </div>
            </li>
        @empty
            <x-onboarding.error-not-member />
        @endforelse
    </ul>
    <form action="{{ route('onboarding.completed') }}" method="post">
        @csrf

        <div class="flex justify-between mt-4">
            <flux:button type="button" variant="outline" color="gray" data-prev-btn>戻る</flux:button>
            <flux:button type="submit" variant="primary" color="green">次へ</flux:button>
        </div>
    </form>

</div>
