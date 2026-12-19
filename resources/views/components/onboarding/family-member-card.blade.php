{{-- オンボーディングの家族メンバーカード --}}
@props(['member'])
<li>
    <div class="flex items-center gap-3 border rounded-sm py-2 mt-2">
        <img src="{{ asset('images/adult.svg') }}" alt="adultIcon" class="w-8 h-8 ml-4">
        <div>
            <h3>{{ $member->name }}</h3>
            <p class="text-gray-300 font-medium">{{ $member->age_group }}</p>
        </div>
        <div class="ml-auto flex items-center gap-2 px-4 py-2">
            <flux:button variant="outline" class="!bg-gray-100"
                href="{{ route('onboarding.member-edit', ['id' => $member->id]) }}">編集
            </flux:button>

            <form action="{{ route('onboarding.member-delete', ['id' => $member->id]) }}" method="post">
                @csrf
                @method('DELETE')

                    <flux:button type="submit" variant="outline" class="!bg-red-100 !text-red-600">削除
                    </flux:button>
            </form>
        </div>
    </div>
</li>
