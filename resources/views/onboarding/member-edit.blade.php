<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css'])
    <title>Member-Edit</title>
</head>

<body>
    <main class="mx-auto min-h-screen w-full max-w-md px-4">
        <h1 class="onboarding-title">家族メンバーの編集</h1>
        <p class="onboarding-description">家族のメンバーの詳細の編集ができます</p>

        <form action="{{ route('onboarding.member-update', $member->id) }}" method="POST" class="mt-6 space-y-6">
            @csrf
            @method('PUT')
            {{-- 名前入力 --}}
            <div>
                <label for="name" class="mb-2 block font-medium">名前</label>
                <x-error-message name="name" />
                <input type="text" name="name" id="name" placeholder="例：父、母、長男"
                    class="w-full rounded-lg border border-gray-300 px-4 py-3" value="{{ old('name', $member->name) }}">
            </div>

            {{-- 大人子供の区分 --}}
            <fieldset>
                <legend class="mb-2 font-medium">区分</legend>
                <x-error-message name="age_group" />
                <div class="grid grid-cols-2 gap-2">
                    <label class="radio-option"><input type="radio" name="age_group" value="adult"
                            @checked(old('age_group', $member->age_group) === 'adult')>大人</label>
                    <label class="radio-option"><input type="radio" name="age_group" value="child"
                            @checked(old('age_group', $member->age_group) === 'child')>子供</label>
                </div>
            </fieldset>

            {{-- 食べる量 --}}
            <fieldset>
                <legend class="mb-2 font-medium">食べる量</legend>
                <x-error-message name='portion_size' />
                <div class="grid grid-cols-3 gap-2">
                    <label class="radio-option"><input type="radio" name="portion_size" value="1.5"
                            @checked(old('portion_size', $member->portion_size) === '1.5')>多め</label>
                    <label class="radio-option"><input type="radio" name="portion_size" value="1.0"
                            @checked(old('portion_size', $member->portion_size) === '1.0')>普通</label>
                    <label class="radio-option"><input type="radio" name="portion_size" value="0.7"
                            @checked(old('portion_size', $member->portion_size) === '0.7')>少なめ</label>
                </div>
            </fieldset>

            {{-- アレルギーをforeachで配列の中から取り出して表示する --}}
            @php
                $allergies = \App\Models\FamilyMember::ALLERGIES;
            @endphp
            {{-- アレルギー --}}
            <fieldset>
                <legend class="mb-2 font-medium">アレルギー</legend>
                @if ($errors->has('allergies'))
                    <x-error-message name="allergies" />
                @else
                    <x-error-message name="allergies.*" />
                @endif
                <div class="flex flex-wrap gap-2">
                    @foreach ($allergies as $allergyKey => $allergyValue)
                        <label class="allergy-option cursor-pointer rounded-lg border px-4 py-2">
                            <input type="checkbox" name="allergies[]" value="{{ $allergyKey }}" class="sr-only"
                                @checked(in_array($allergyKey, old('allergies', $member->allergies ?? [])))>{{ $allergyValue }}
                        </label>
                    @endforeach
                </div>
            </fieldset>

            {{-- その他のアレルギー --}}
            <div>
                <label for="allergy_other" class="mb-2 block font-medium">その他のアレルギー</label>
                <x-error-message name='allergy_other' />
                <input type="text" name="allergy_other" id="allergy_other" 例：りんご、バナナ"
                    class="w-full rounded-lg border border-gray-300 px-4 py-3" value="{{ old('allergy_other', $member->allergy_other) }}">
            </div>

            {{-- 苦手な食べ物 --}}
            <div>
                <label for="not_like_foods" class="mb-2 block font-medium">苦手な食べ物</label>
                <x-error-message name='not_like_foods' />
                <input type="text" name="not_like_foods" id="not_like_foods" placeholder="例：ピーマン、なす"
                    class="w-full rounded-lg border border-gray-300 px-4 py-3" value="{{ old('not_like_foods', $member->not_like_foods) }}">
            </div>

            {{-- 送信ボタン --}}
            <flux:button type="submit" variant="primary" color="green" class="w-full mt-4">
                更新する
            </flux:button>
            <flux:button type="button" variant="outline" color="gray" class="w-full mb-4 "
                href="{{ route('onboarding.index', ['step' => 2]) }}">
                戻る
            </flux:button>
        </form>
    </main>
</body>

</html>
